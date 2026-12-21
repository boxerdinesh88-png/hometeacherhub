<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'teacher_id', 'plan_id', 'email', 'amount', 'plan_label', 'payment_id', 'status', 'assigned_to',
    ];

    protected $casts = ['amount' => 'decimal:2'];

    public function teacher(): BelongsTo { return $this->belongsTo(Teacher::class); }
    public function plan(): BelongsTo { return $this->belongsTo(Plan::class); }
    public function assignedTo(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
}
