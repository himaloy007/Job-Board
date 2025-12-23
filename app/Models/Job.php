<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Job extends Model
{
    use HasFactory;

    protected $table = 'job_boards';

    protected $fillable = [
        'title',
        'description',
        'budget',
        'deadline',
    ];

    /**
     * Get all of the job's comments.
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Scope a query to only include high value jobs.
     */
    public function scopeHighValue(Builder $query): void
    {
        $query->where('budget', '>', 1000);
    }
}
