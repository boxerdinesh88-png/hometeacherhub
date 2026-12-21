<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'email', 'phone', 'alternate_contact',
        'gender', 'experience', 'qualifications', 'expected_fees', 'vehicle_owned',
        'teaching_mode', 'location', 'permanent_address', 'billing_address',
        'subjects', 'classes',
    ];

    protected $casts = ['vehicle_owned' => 'boolean', 'expected_fees' => 'decimal:2'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }
    public function followUps(): HasMany { return $this->hasMany(FollowUp::class); }
    public function enquiryViews(): HasMany { return $this->hasMany(EnquiryView::class); }
    public function documents(): HasMany { return $this->hasMany(TeacherDocument::class); }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    /** The subscription currently allowed to unlock leads, or null. */
    public function activeSubscription(): ?Subscription
    {
        return $this->subscriptions()->where('status', 'active')->latest('start_date')->first();
    }
}
