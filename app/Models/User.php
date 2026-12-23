<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'username', 'phone', 'department', 'position', 'hire_date', 'salary', 'notes', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $attributes = ['status' => 'Active']; // same default as the column

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /** Anyone who may open the admin panel. */
    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'staff'], true) && $this->status === 'Active';
    }

    /** $permission is "menu.action" from config/permissions.php. */
    public function allowed(string $permission): bool
    {
        if (! $this->isStaff()) {
            return false;
        }
        if ($this->isAdmin()) {
            return true;
        }
        if (in_array($permission, ['staff.create', 'staff.edit', 'staff.delete'], true)) {
            return false;
        }

        return $this->roles->contains(fn (Role $r) => $r->is_active && in_array($permission, $r->permissions ?? [], true));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'hire_date' => 'date',
            'salary' => 'decimal:2',
            'last_login_at' => 'datetime',
        ];
    }
}
