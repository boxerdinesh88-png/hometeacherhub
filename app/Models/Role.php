<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $fillable = ['name', 'description', 'is_active', 'permissions'];

    protected $casts = ['is_active' => 'boolean', 'permissions' => 'array'];

    public function users(): BelongsToMany { return $this->belongsToMany(User::class); }

    /** ["Create Teachers", "List Teachers", ...] */
    public function permissionLabels(): array
    {
        return array_map(function (string $p) {
            [$menu, $action] = explode('.', $p);

            return ($action === 'show' ? 'Show Menu' : ucfirst($action)).' '.config("permissions.menus.$menu");
        }, $this->permissions ?? []);
    }
}
