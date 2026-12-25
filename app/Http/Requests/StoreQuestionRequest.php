<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->checkRole(UserRole::ADMIN);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'question' => 'required_without_all:uploaded_image,uploaded_audio,image,audio,tmdb_image|nullable|string|min:3',
            'quizzes' => 'nullable|array',
            'answers' => [
                'required',
                'array',
                Rule::when($this->boolean('is_manual'), 'min:1', 'min:2'),
            ],
            'answers.*.id' => 'required',
            'answers.*.text' => 'required_without_all:answers.*.image,answers.*.tmdb_image|nullable|string|min:1',
            'answers.*.is_correct' => 'required|boolean',
            'answers.*.image' => 'required_without_all:answers.*.text,answers.*.tmdb_image|nullable|string',
            'answers.*.tmdb_image' => 'nullable|string',
            'answer_images' => 'nullable|array',
            'uploaded_image' => 'required_without_all:question,image,audio,uploaded_audio,tmdb_image|nullable|mimes:jpg,jpeg,png|max:2048',
            'uploaded_audio' => 'required_without_all:question,image,audio,uploaded_image,tmdb_image|nullable|mimes:mp3,wav,m4a|max:2048',
            'tmdb_image' => 'nullable|string',
            'image' => 'required_without_all:question,uploaded_image,audio,uploaded_audio,tmdb_image|nullable|string',
            'post_answer_info' => 'nullable|array',
            'post_answer_info.text' => 'nullable|string|max:1000',
            'post_answer_info.image' => 'nullable|string',
            'post_answer_image' => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'is_ai' => 'required|boolean',
            'is_manual' => 'required|boolean',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('answers') && is_string($this->input('answers'))) {
            $this->merge([
                'answers' => json_decode($this->input('answers'), true),
            ]);
        }
        if ($this->has('post_answer_info') && is_string($this->input('post_answer_info'))) {
            $decoded = json_decode($this->input('post_answer_info'), true);
            $this->merge([
                'post_answer_info' => is_array($decoded) ? $decoded : null,
            ]);
        }
    }
}
