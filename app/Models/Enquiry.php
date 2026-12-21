<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Enquiry extends Model
{
    public const MAX_VIEWS = 8;

    protected $fillable = [
        'student_name', 'phone', 'gender_required', 'location', 'teaching_mode', 'grade',
        'subjects', 'sessions_per_month', 'budget', 'start_date', 'requirements',
        'views_count', 'status', 'close_reason',
    ];

    protected $casts = ['start_date' => 'date'];

    public function views(): HasMany { return $this->hasMany(EnquiryView::class); }

    /**
     * Teacher spends one lead credit to unlock this enquiry's contact.
     * Returns the view, or null if the teacher has no credit / the lead is full.
     * Re-opening an enquiry the teacher already unlocked is free.
     */
    public function unlockFor(Teacher $teacher): ?EnquiryView
    {
        return DB::transaction(function () use ($teacher) {
            $enquiry = self::whereKey($this->id)->lockForUpdate()->first();

            if ($enquiry->status === 'Closed') {
                return null;
            }

            $existing = EnquiryView::where(['enquiry_id' => $enquiry->id, 'teacher_id' => $teacher->id])->first();
            if ($existing) {
                return $existing;
            }

            $active = $teacher->activeSubscription();
            $sub = $active ? Subscription::whereKey($active->id)->lockForUpdate()->first() : null;
            if (! $sub || $sub->leadsRemaining() < 1) {
                return null;
            }

            $view = EnquiryView::create(['enquiry_id' => $enquiry->id, 'teacher_id' => $teacher->id]);
            $sub->increment('leads_used');
            $enquiry->increment('views_count'); // also updates $enquiry->views_count in memory

            if ($enquiry->views_count >= self::MAX_VIEWS) {
                $enquiry->update(['status' => 'Closed', 'close_reason' => 'Teacher Limit Reached']);
            }

            return $view;
        });
    }
}
