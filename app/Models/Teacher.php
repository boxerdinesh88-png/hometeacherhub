<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;

class Teacher extends Model
{
    use Notifiable;

    public const MODES = ['Onsite', 'Online', 'Hybrid'];

    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'email', 'phone', 'alternate_contact',
        'gender', 'experience', 'qualifications', 'expected_fees', 'vehicle_owned',
        'teaching_mode', 'location', 'permanent_address', 'current_address', 'billing_address',
        'subjects', 'classes', 'class_subjects', 'date_of_birth',
    ];

    protected $casts = [
        'vehicle_owned' => 'boolean', 'expected_fees' => 'decimal:2',
        'class_subjects' => 'array', 'date_of_birth' => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }
    public function followUps(): HasMany { return $this->hasMany(FollowUp::class); }
    public function latestFollowUp(): HasOne { return $this->hasOne(FollowUp::class)->latestOfMany(); }
    public function enquiryViews(): HasMany { return $this->hasMany(EnquiryView::class); }
    public function documents(): HasMany { return $this->hasMany(TeacherDocument::class); }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    /** Case / Interested / Not Interested with no news for a week: any staff member may pick them up. */
    public function scopeInPool(Builder $q): void
    {
        $q->whereHas('latestFollowUp', fn ($f) => $f->whereIn('follow_ups.status', FollowUp::POOL_STATUSES)
            ->where('follow_ups.updated_at', '<', now()->subDays(FollowUp::POOL_DAYS)));
    }

    /** A teacher is the client of whoever wrote the latest follow-up. */
    public function scopeClientOf(Builder $q, User $staff): void
    {
        $q->whereHas('latestFollowUp', fn ($f) => $f->where('follow_ups.user_id', $staff->id));
    }

    public function scopeSearch(Builder $q, ?string $term): void
    {
        $q->when($term, fn ($q) => $q->where(fn ($w) => $w
            ->whereLike('teachers.first_name', "%$term%")->orWhereLike('teachers.last_name', "%$term%")
            ->orWhereLike('teachers.email', "%$term%")->orWhereLike('teachers.phone', "%$term%")->orWhereLike('teachers.location', "%$term%")
            ->when(ctype_digit(ltrim($term, '#')), fn ($w) => $w->orWhere('teachers.id', ltrim($term, '#')))));
    }

    /** Paid plans that have not expired. A teacher can hold several after renewing early. */
    public function activeSubscriptions(): HasMany
    {
        return $this->subscriptions()->active();
    }

    /** The subscription the next unlock is charged to: one with credits left, soonest to expire first. */
    public function activeSubscription(): ?Subscription
    {
        return $this->activeSubscriptions()->orderByRaw('leads_used >= leads_total')
            ->orderBy('end_date')->orderBy('id')->first();
    }

    /**
     * Subjects picked per class, e.g. ['VII' => ['English']].
     * The signup form only saves flat lists, so those are expanded until the teacher saves the Teaching Subjects tab.
     */
    public function pickedSubjects(): array
    {
        if ($this->class_subjects !== null) {
            return $this->class_subjects;
        }

        $groups = explode(', ', (string) $this->classes);
        $subjects = explode(', ', (string) $this->subjects);
        $picked = [];
        foreach (config('teaching') as $row) {
            $match = array_values(array_intersect($row['subjects'], $subjects));
            if ($match && in_array($row['group'], $groups, true)) {
                $picked += array_fill_keys($row['classes'], $match);
            }
        }

        return $picked;
    }

    /** Does this enquiry fit the subjects the teacher picked? A teacher who picked nothing gets everything. */
    public function suits(Enquiry $enquiry): bool
    {
        $picked = $this->pickedSubjects();
        $classes = array_merge(...array_column(config('teaching'), 'classes'));
        if (! $picked) {
            return true;
        }

        // Admins can type any class name; one we do not know cannot rule a teacher out.
        $mine = in_array($enquiry->grade, $classes, true) ? ($picked[$enquiry->grade] ?? []) : array_merge(...array_values($picked));
        $wanted = array_map('trim', explode(',', $enquiry->subjects));

        return $mine && (in_array('All Subjects', [...$mine, ...$wanted], true) || array_intersect($mine, $wanted));
    }

    /** Keeps only class and subject names from our own list, whatever the form sent. */
    public static function knownSubjects(array $input): array
    {
        $picked = [];
        foreach (config('teaching') as $row) {
            foreach ($row['classes'] as $class) {
                $chosen = (array) ($input[$class] ?? []);
                $picked[$class] = array_values(array_filter($row['subjects'], fn ($s) => in_array($s, $chosen, true)));
            }
        }

        return array_filter($picked);
    }

    /** Saves the per-class picks and keeps the flat lists used by the public search in step. */
    public function savePickedSubjects(array $picked): void
    {
        $groups = array_filter(config('teaching'), fn ($row) => array_intersect($row['classes'], array_keys($picked)));

        $this->update([
            'class_subjects' => $picked,
            'subjects' => implode(', ', array_unique(array_merge(...array_values($picked)))),
            'classes' => implode(', ', array_unique(array_column($groups, 'group'))),
        ]);
    }
}
