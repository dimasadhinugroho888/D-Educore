<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title', 'content', 'posted_by', 'file_path', 'file_name',
    'target_audience', 'class_group',
])]
class Announcement extends Model
{
    use HasFactory;

    public function postedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function isVisibleTo(User $user): bool
    {
        return match ($this->target_audience) {
            'all' => true,
            'students' => $user->isStudent(),
            'instructors' => $user->isInstructor() || $user->isAdminOrClerk(),
            'specific_class' => $user->isStudent()
                && $user->class_group === $this->class_group,
            default => false,
        };
    }
}
