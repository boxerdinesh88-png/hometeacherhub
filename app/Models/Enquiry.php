<?php

namespace App\Models;

use App\Notifications\NewEnquiry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Enquiry extends Model
{
    public const MAX_VIEWS = 8;

    protected $fillable = [
        'student_name', 'phone', 'gender_required', 'location', 'teaching_mode', 'grade',
        'subjects', 'sessions_per_month', 'budget', 'start_date', 'requirements',
        'views_count', 'status', 'close_reason', 'email',
    ];

    protected $casts = ['start_date' => 'date'];

    public function views(): HasMany { return $this->hasMany(EnquiryView::class); }

    /** "Class VII", but "Nursery" and "B.Tech" stay as they are. */
    public function classLabel(): string
    {
        return preg_match('/^[IVX]+$/', $this->grade) ? "Class {$this->grade}" : $this->grade;
    }

    /** Emails tutors who have credits and teach this. Plans with advance alerts hear 15 minutes before the rest. */
    public function alertTeachers(): void
    {
        if ($this->status !== 'Open') {
            return;
        }

        Teacher::whereHas('subscriptions', fn ($q) => $q->active()->whereColumn('leads_used', '<', 'leads_total'))
            ->with(['subscriptions' => fn ($q) => $q->active()->with('plan')])
            ->each(function (Teacher $t) {
                if (! $t->suits($this)) {
                    return;
                }
                $early = $t->subscriptions->contains(fn ($s) => in_array(Plan::ADVANCE_ALERTS, $s->plan?->features ?? [], true));
                $t->notify((new NewEnquiry($this))->delay($early ? null : now()->addMinutes(15)));
            });
    }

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
