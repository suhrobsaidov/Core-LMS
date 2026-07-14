<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ExamSectionType;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ExamSection extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'exam_id',
        'type',
        'title',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'type' => ExamSectionType::class,
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'exam_section_question')
            ->withPivot(['sort_order', 'points'])
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }
}