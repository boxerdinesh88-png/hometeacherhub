<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['name', 'students', 'validity_days', 'price', 'features', 'is_active'];

    protected $casts = ['features' => 'array', 'is_active' => 'boolean', 'price' => 'decimal:2'];
}
