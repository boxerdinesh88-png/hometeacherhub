<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    /** Feature text that lets a tutor hear about new enquiries before everyone else. */
    public const ADVANCE_ALERTS = '15 min advance alerts';

    protected $fillable = ['name', 'students', 'validity_days', 'price', 'features', 'is_active'];

    protected $casts = ['features' => 'array', 'is_active' => 'boolean', 'price' => 'decimal:2'];
}
