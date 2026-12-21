<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherDocument extends Model
{
    protected $fillable = ['teacher_id', 'type', 'label', 'path', 'original_name'];

    public function teacher(): BelongsTo { return $this->belongsTo(Teacher::class); }

    public const TYPES = [
        'id_proof' => 'ID Proof',
        'photo' => 'Passport-size Photo',
        'qualification' => 'Highest Qualification Certificate',
        'address_proof' => 'Address Proof',
        'experience_certificate' => 'Experience Certificate',
    ];
}
