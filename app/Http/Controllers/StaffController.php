<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Staff accounts and their roles. The routes let only full admins change anything here. */
class StaffController extends Controller
{
    private const STATUSES = ['Active', 'Inactive', 'Suspended'];

    private function staff(): Builder
    {
        return User::whereIn('role', ['admin', 'staff']);
    }

    /** Teachers live in the same table; they must not be reachable from staff URLs. */
    private function mustBeStaff(User $user): void
    {
        abort_unless(in_array($user->role, ['admin', 'staff'], true), 404);
    }

    public function index(Request $request)
    {
        $q = $request->string('q')->trim()->value();
        $dept = $request->string('department')->trim()->value();
        $byStatus = $this->staff()->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.staff.index', [
            'counts' => [
                'total' => $byStatus->sum(), 'active' => $byStatus['Active'] ?? 0, 'inactive' => $byStatus['Inactive'] ?? 0, 'suspended' => $byStatus['Suspended'] ?? 0,
                'departments' => $this->staff()->whereNotNull('department')->distinct()->count('department'),
            ],
            'staff' => $this->staff()->with('roles')
                ->when($request->boolean('deleted'), fn ($w) => $w->withTrashed())
                ->when($q, fn ($w) => $w->where(fn ($x) => $x->whereLike('name', "%$q%")->orWhereLike('email', "%$q%")->orWhereLike('department', "%$q%")))
                ->when($dept, fn ($w) => $w->whereLike('department', "%$dept%"))
                ->when(in_array($request->query('status'), self::STATUSES, true), fn ($w) => $w->where('status', $request->query('status')))
                ->latest('id')->paginate(25)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.staff.form', ['user' => new User(), 'roles' => Role::where('is_active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->staffData($request, new User());
        $user = User::create(Arr::except($data, 'roles') + ['role' => 'staff']);
        $user->roles()->sync($data['roles'] ?? []);

        return redirect()->route('admin.staff.show', $user)->with('ok', 'Staff member created.');
    }

    public function show(User $user)
    {
        $this->mustBeStaff($user);

        return view('admin.staff.show', ['user' => $user->load('roles')]);
    }

    public function edit(User $user)
    {
        $this->mustBeStaff($user);

        return view('admin.staff.form', ['user' => $user->load('roles'), 'roles' => Role::where('is_active', true)->orderBy('name')->get()]);
    }

    public function update(Request $request, User $user)
    {
        $this->mustBeStaff($user);
        $data = $this->staffData($request, $user);
        if ($user->isAdmin()) {
            $data['status'] = 'Active'; // nobody can lock the last admin out
        }
        $user->update(Arr::except($data, 'roles'));
        // Inactive roles are not on the form, so keep the ones this person already has.
        $user->roles()->sync([...$data['roles'] ?? [], ...$user->roles()->where('is_active', false)->pluck('roles.id')]);

        return redirect()->route('admin.staff.show', $user)->with('ok', 'Staff member updated.');
    }

    private function staffData(Request $request, User $user): array
    {
        return $request->validate([
            'username' => ['nullable', 'alpha_dash', 'max:60', Rule::unique('users')->ignore($user)], // no "@", so it never looks like an email
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'department' => ['nullable', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:100'],
            'hire_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'notes' => ['nullable', 'string', 'max:2000'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', Rule::exists('roles', 'id')->where('is_active', true)],
        ] + ($user->exists ? [] : ['password' => ['required', 'string', 'min:8', 'confirmed']]));
    }

    public function updateStatus(Request $request, User $user)
    {
        $this->mustBeStaff($user);
        $data = $request->validate(['status' => ['required', Rule::in(self::STATUSES)]]);
        if ($user->isAdmin()) {
            return back()->with('error', 'A full admin cannot be switched off here.');
        }
        $user->update($data);

        return back()->with('ok', 'Status updated.');
    }

    public function editPassword(User $user)
    {
        $this->mustBeStaff($user);

        return view('admin.password', ['name' => $user->name, 'action' => route('admin.staff.password.update', $user), 'back' => route('admin.staff.show', $user)]);
    }

    public function updatePassword(Request $request, User $user)
    {
        $this->mustBeStaff($user);
        $data = $request->validate(['password' => ['required', 'string', 'min:8', 'confirmed']]);
        $user->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60)])->save();

        return redirect()->route('admin.staff.show', $user)->with('ok', 'Password changed.');
    }

    public function destroy(User $user)
    {
        $this->mustBeStaff($user);
        if ($user->isAdmin()) {
            return back()->with('error', 'A full admin cannot be deleted here.');
        }
        $user->delete();

        return redirect()->route('admin.staff')->with('ok', 'Staff member deleted. Tick "Include deleted staff" to bring them back.');
    }

    public function restore(User $user)
    {
        $this->mustBeStaff($user);
        $user->restore();

        return redirect()->route('admin.staff.show', $user)->with('ok', 'Staff member restored.');
    }

    // ---- Roles ----

    public function roles(Request $request)
    {
        $q = $request->string('q')->trim()->value();
        $all = Role::get(['is_active', 'permissions']);

        return view('admin.staff.roles', [
            'counts' => ['total' => $all->count(), 'active' => $all->where('is_active', true)->count(), 'inactive' => $all->where('is_active', false)->count(),
                'permissions' => $all->flatMap(fn ($r) => $r->permissions ?? [])->unique()->count()],
            'roles' => Role::withCount('users')->when($q, fn ($w) => $w->whereLike('name', "%$q%"))
                ->when(in_array($request->query('active'), ['0', '1'], true), fn ($w) => $w->where('is_active', $request->query('active')))
                ->latest('id')->paginate(25)->withQueryString(),
        ]);
    }

    public function createRole()
    {
        return view('admin.staff.role-form', ['role' => new Role(['is_active' => true])]);
    }

    public function storeRole(Request $request)
    {
        $role = Role::create($this->roleData($request, new Role()));

        return redirect()->route('admin.roles.show', $role)->with('ok', 'Role created.');
    }

    public function showRole(Role $role)
    {
        return view('admin.staff.role-show', ['role' => $role, 'staff' => $role->users()->orderBy('name')->get()]);
    }

    public function editRole(Role $role)
    {
        return view('admin.staff.role-form', ['role' => $role]);
    }

    public function updateRole(Request $request, Role $role)
    {
        $role->update($this->roleData($request, $role));

        return redirect()->route('admin.roles.show', $role)->with('ok', 'Role updated.');
    }

    public function destroyRole(Role $role)
    {
        $role->delete(); // staff keep their account and lose only this role's permissions

        return redirect()->route('admin.roles')->with('ok', 'Role deleted.');
    }

    private function roleData(Request $request, Role $role): array
    {
        $known = [];
        foreach (config('permissions.menus') as $menu => $_) {
            foreach (config('permissions.actions') as $action => $_) {
                $known[] = "$menu.$action";
            }
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles')->ignore($role)],
            'description' => ['nullable', 'string', 'max:1000'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [Rule::in($known)],
        ]);

        return ['permissions' => $data['permissions'] ?? [], 'is_active' => $request->boolean('is_active')] + $data;
    }
}
