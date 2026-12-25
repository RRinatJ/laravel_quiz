<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property bool $is_manual
 * @property array{text?: string|null, image?: string|null}|null $post_answer_info
 */
final class QuestionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'question' => $this->question,
            'image' => $this->image,
            'audio' => $this->audio,
            'post_answer_info' => $this->post_answer_info,
            'quizzes' => $this->quizzes,
            'answers' => $this->answers->map(fn ($answer): array => [
                'id' => $answer->id,
                'text' => $answer->text,
                'image' => $answer->image,
                'is_correct' => $answer->is_correct,
            ])->toArray(),
            'is_ai' => $this->is_ai,
            'is_manual' => $this->is_manual,
        ];
    }
}
