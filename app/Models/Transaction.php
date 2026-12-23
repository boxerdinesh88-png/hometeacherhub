<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Transaction extends Model
{
    protected $fillable = [
        'teacher_id', 'plan_id', 'email', 'amount', 'plan_label', 'payment_id', 'status', 'assigned_to',
        'verification_status', 'contact_limit', 'validity_days', 'start_date', 'end_date',
    ];

    protected $casts = ['amount' => 'decimal:2', 'start_date' => 'date', 'end_date' => 'date'];

    public function teacher(): BelongsTo { return $this->belongsTo(Teacher::class); }
    public function plan(): BelongsTo { return $this->belongsTo(Plan::class); }
    public function assignedTo(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to')->withTrashed(); }

    public static function newPaymentId(string $prefix): string
    {
        return $prefix.now()->format('YmdHis').Str::lower(Str::random(6));
    }

    /** Confirms the payment and starts the plan. Returns false when somebody already decided it. */
    public function approve(): bool
    {
        return DB::transaction(function () {
            $tx = self::whereKey($this->id)->lockForUpdate()->first(); // two clicks must not start two plans
            if ($tx->verification_status !== 'Pending' || $tx->status === 'Completed') {
                return false;
            }
            $tx->update(['status' => 'Completed', 'verification_status' => 'Approved']);

            $leads = $tx->contact_limit ?? $tx->plan?->students;
            if ($leads) {
                $start = $tx->start_date ?? today();
                Subscription::create([
                    'teacher_id' => $tx->teacher_id,
                    'plan_id' => $tx->plan_id,
                    'custom_name' => $tx->plan_id ? null : $tx->plan_label,
                    'leads_total' => $leads,
                    'leads_used' => 0,
                    'price' => $tx->amount,
                    'start_date' => $start,
                    'end_date' => $tx->end_date ?? $start->copy()->addDays($tx->validity_days ?? $tx->plan->validity_days),
                    'status' => 'active',
                ]);
            }

            return true;
        });
    }
}
