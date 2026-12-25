<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Enums\UserRole;
use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

final class QuestionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_question_index(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);
        Question::factory()->has(Answer::factory()->count(4))->count(3)->create();
        $response = $this->actingAs($user)->get(route('question.index'));
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page): Assert => $page
            ->component('Question/QuestionList')
            ->has('questions.data', 3)
            ->has('questions.data.0', fn (Assert $question): Assert => $question
                ->where('id', Question::query()->first()->id)
                ->has('answers', 4)
                ->etc()
            )
            ->has('message')
            ->has('error'));
    }

    public function test_question_create(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);
        $response = $this->actingAs($user)->get(route('question.create'));

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page): Assert => $page
            ->component('Question/QuestionForm'));
    }

    public function test_question_store_validation_error(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);
        $response = $this->actingAs($user)->post(route('question.store'), [
            'question' => '',
            'answers' => [],
        ]);
        $response->assertStatus(302);
        $response->assertSessionHasErrors(['question', 'answers']);
    }

    public function test_question_store_success(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);
        $response = $this->actingAs($user)->post(route('question.store'), [
            'question' => 'Sample Question',
            'answers' => [
                ['id' => '111', 'text' => 'Answer 1', 'is_correct' => false],
                ['id' => '222', 'text' => 'Answer 2', 'is_correct' => true],
                ['id' => '333', 'text' => 'Answer 3', 'is_correct' => false],
                ['id' => '444', 'text' => 'Answer 4', 'is_correct' => false],
            ],
            'is_ai' => false,
            'is_manual' => false,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('question.index'));
        $this->assertDatabaseHas('questions', ['question' => 'Sample Question']);
    }

    public function test_question_store_with_post_answer_info(): void
    {
        Storage::fake('public');
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);

        $response = $this->actingAs($user)->post(route('question.store'), [
            'question' => 'Question with post answer info',
            'answers' => [
                ['id' => '111', 'text' => 'Answer 1', 'is_correct' => true],
                ['id' => '222', 'text' => 'Answer 2', 'is_correct' => false],
            ],
            'post_answer_info' => [
                'text' => '  Read more about this topic.  ',
                'image' => '',
            ],
            'post_answer_image' => UploadedFile::fake()->image('post-answer.png'),
            'is_ai' => false,
            'is_manual' => false,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $question = Question::query()->where('question', 'Question with post answer info')->firstOrFail();
        $this->assertSame('Read more about this topic.', $question->post_answer_info['text']);
        $this->assertNotEmpty($question->post_answer_info['image']);
        Storage::disk('public')->assertExists($question->post_answer_info['image']);
    }

    public function test_question_store_post_answer_info_validation_error(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);

        $response = $this->actingAs($user)->post(route('question.store'), [
            'question' => 'Sample Question',
            'answers' => [
                ['id' => '111', 'text' => 'Answer 1', 'is_correct' => true],
                ['id' => '222', 'text' => 'Answer 2', 'is_correct' => false],
            ],
            'post_answer_info' => ['text' => str_repeat('a', 1001), 'image' => ''],
            'is_ai' => false,
            'is_manual' => false,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['post_answer_info.text']);
    }

    public function test_question_edit(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);
        $question = Question::factory()->has(Answer::factory()->count(4))->create([
            'post_answer_info' => ['text' => 'Extra detail', 'image' => null],
        ]);
        $response = $this->actingAs($user)->get(route('question.edit', $question->id));

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page): Assert => $page
            ->component('Question/QuestionForm')
            ->where('question.data.post_answer_info.text', 'Extra detail')
            ->has('message'));
    }

    public function test_question_update_validation_error(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);
        $question = Question::factory()->has(Answer::factory()->count(4))->create();
        $response = $this->actingAs($user)->post(route('question.update', $question->id), [
            'question' => '',
            'answers' => [],
            'is_ai' => false,
            'is_manual' => false,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['question', 'answers']);
    }

    public function test_question_update_success(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);
        $question = Question::factory()->has(Answer::factory()->count(4))->create();

        $response = $this->actingAs($user)->post(route('question.update', $question->id), [
            'question' => 'Updated Question',
            'answers' => $question->answers->toArray(),
            'is_ai' => false,
            'is_manual' => false,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('question.edit', $question->id));
        $this->assertDatabaseHas('questions', ['id' => $question->id, 'question' => 'Updated Question']);
        $this->assertDatabaseHas('answers', ['question_id' => $question->id, 'text' => $question->answers->first()->text]);
    }

    public function test_question_update_post_answer_info(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);
        $question = Question::factory()->has(Answer::factory()->count(4))->create([
            'post_answer_info' => ['text' => 'Old detail', 'image' => null],
        ]);

        $response = $this->actingAs($user)->post(route('question.update', $question->id), [
            'question' => 'Updated Question',
            'answers' => $question->answers->toArray(),
            'post_answer_info' => ['text' => 'New detail', 'image' => 'images/existing.png'],
            'is_ai' => false,
            'is_manual' => false,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $question->refresh();
        $this->assertSame(['text' => 'New detail', 'image' => 'images/existing.png'], $question->post_answer_info);
    }

    public function test_question_destroy(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => UserRole::ADMIN]);
        $question = Question::factory()->has(Answer::factory()->count(4))->create();
        $response = $this->actingAs($user)->delete(route('question.destroy', $question->id));

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('question.index'));
        $this->assertDatabaseMissing('questions', ['id' => $question->id]);
    }

    public function test_question_routes_require_authentication(): void
    {
        $question = Question::factory()->has(Answer::factory()->count(4))->create();

        $this->get(route('question.index'))->assertRedirect(route('login'));
        $this->get(route('question.create'))->assertRedirect(route('login'));
        $this->post(route('question.store'), [])->assertRedirect(route('login'));
        $this->get(route('question.edit', $question->id))->assertRedirect(route('login'));
        $this->post(route('question.update', $question->id), [])->assertRedirect(route('login'));
        $this->delete(route('question.destroy', $question->id))->assertRedirect(route('login'));
    }
}
