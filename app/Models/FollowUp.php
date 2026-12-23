<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FollowUp extends Model
{
    public const STATUSES = ['Received Amount', 'In Process', 'Case', 'Not Interested', 'Interested'];

    /** After this many days without an update, a client in one of these states is open to all staff. */
    public const POOL_DAYS = 7;
    public const POOL_STATUSES = ['Case', 'Not Interested', 'Interested'];

    protected $fillable = ['teacher_id', 'user_id', 'plan_id', 'amount', 'status', 'remarks'];

    protected $casts = ['amount' => 'decimal:2'];

    public function teacher(): BelongsTo { return $this->belongsTo(Teacher::class); }
    public function staff(): BelongsTo { return $this->belongsTo(User::class, 'user_id')->withTrashed(); }
    public function plan(): BelongsTo { return $this->belongsTo(Plan::class); }
}
