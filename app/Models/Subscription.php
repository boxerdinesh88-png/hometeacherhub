<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'teacher_id', 'plan_id', 'custom_name', 'leads_total', 'leads_used',
        'price', 'start_date', 'end_date', 'status',
    ];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'price' => 'decimal:2'];

    public function teacher(): BelongsTo { return $this->belongsTo(Teacher::class); }
    public function plan(): BelongsTo { return $this->belongsTo(Plan::class); }

    /** Paid and not expired. */
    public function scopeActive(Builder $q): void
    {
        $q->where('status', 'active')
            ->where(fn ($w) => $w->whereNull('end_date')->orWhereDate('end_date', '>=', today()));
    }

    public function leadsRemaining(): int
    {
        return max($this->leads_total - $this->leads_used, 0);
    }

    public function label(): string
    {
        return $this->custom_name ?: ($this->plan?->name ?? 'Plan');
    }
}
