<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'exam_id', 'question_text', 'question_type', 'option_a', 'option_b', 'option_c',
    'option_d', 'option_e', 'correct_answer', 'explanation', 'difficulty_level',
    'marks', 'order',
])]
class Question extends Model
{
    use HasFactory;

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function options(): array
    {
        $options = [];
        foreach (['A', 'B', 'C', 'D', 'E'] as $letter) {
            $key = 'option_'.strtolower($letter);
            if (! empty($this->{$key})) {
                $options[$letter] = $this->{$key};
            }
        }

        return $options;
    }

    public function isMcq(): bool
    {
        return in_array($this->question_type, ['mcq', 'multiple_correct']);
    }

    public function isTrueFalse(): bool
    {
        return $this->question_type === 'true_false';
    }

    public function isEssay(): bool
    {
        return $this->question_type === 'essay';
    }

    public function isAutoGraded(): bool
    {
        return $this->question_type !== 'essay';
    }
}
