<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\QuestionDifficulty;
use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasFactory, HasUlids, SoftDeletes;

    protected $fillable = [
        'category_id',
        'title',
        'passage',
        'audio_path',
        'question_type',
        'difficulty',
        'points',
        'explanation',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'integer',
            'question_type' => QuestionType::class,
            'difficulty' => QuestionDifficulty::class,
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(QuestionCategory::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class);
    }

    public function examSections(): BelongsToMany
    {
        return $this->belongsToMany(ExamSection::class, 'exam_section_question')
            ->withPivot(['sort_order', 'points'])
            ->withTimestamps();
    }
}
