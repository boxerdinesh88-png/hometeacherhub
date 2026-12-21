<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FollowUp extends Model
{
    protected $fillable = ['teacher_id', 'user_id', 'plan_id', 'amount', 'status', 'remarks'];

    protected $casts = ['amount' => 'decimal:2'];

    public function teacher(): BelongsTo { return $this->belongsTo(Teacher::class); }
    public function staff(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function plan(): BelongsTo { return $this->belongsTo(Plan::class); }
}
