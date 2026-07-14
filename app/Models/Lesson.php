<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LessonStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use HasFactory, HasUlids, SoftDeletes;

    protected $fillable = [
        'group_id',
        'teacher_profile_id',
        'lesson_number',
        'lesson_date',
        'topic',
        'objectives',
        'homework_summary',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'lesson_date' => 'date',
            'lesson_number' => 'integer',
            'status' => LessonStatus::class,
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function teacherProfile(): BelongsTo
    {
        return $this->belongsTo(TeacherProfile::class, 'teacher_profile_id');
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}