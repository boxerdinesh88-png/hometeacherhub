<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    protected $fillable = ['teacher_id', 'name', 'email', 'phone', 'message'];

    public function teacher(): BelongsTo { return $this->belongsTo(Teacher::class); }
}
