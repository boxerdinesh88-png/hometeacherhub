<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnquiryView extends Model
{
    protected $fillable = ['enquiry_id', 'teacher_id'];

    public function enquiry(): BelongsTo { return $this->belongsTo(Enquiry::class); }
    public function teacher(): BelongsTo { return $this->belongsTo(Teacher::class); }
}
