<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubjectScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'result_id',
        'subject_name',
        'subject_code',
        'max_marks',
        'obtained_marks',
        'grade',
        'points',
        'percentage',
        'remarks',
        'teacher_name',
    ];

    protected $casts = [
        'points' => 'decimal:1',
        'percentage' => 'decimal:2',
    ];

    public function result(): BelongsTo
    {
        return $this->belongsTo(Result::class);
    }
}
