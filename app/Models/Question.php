<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @property bool $is_manual
 * @property array{text?: string|null, image?: string|null}|null $post_answer_info
 */
final class Question extends Model
{
    /** @use HasFactory<\Database\Factories\QuestionFactory> */
    use HasFactory;

    use LogsActivity;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'question',
        'image',
        'audio',
        'post_answer_info',
        'is_ai',
        'is_manual',
    ];

    /**
     * @return BelongsToMany<Quiz, $this>
     */
    public function quizzes(): BelongsToMany
    {
        return $this->belongsToMany(Quiz::class)->withTimestamps();
    }

    /**
     * @return HasMany<Answer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * @return HasOne<TmdbImage, $this>
     */
    public function tmdb_image(): HasOne
    {
        return $this->HasOne(TmdbImage::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly($this->fillable)
            ->logOnlyDirty(); // Prevent logging if nothing changed
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'post_answer_info' => 'array',
            'is_ai' => 'boolean',
            'is_manual' => 'boolean',
        ];
    }
}
