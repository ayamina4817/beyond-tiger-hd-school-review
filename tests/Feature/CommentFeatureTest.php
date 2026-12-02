<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_post_a_comment(): void
    {
        $user = User::factory()->create();

        $review = Review::create([
            'user_id' => $user->id,
            'title' => 'テストレビュー',
            'body' => 'コメント投稿テスト用のレビューです。',
            'rating' => 5,
        ]);

        $response = $this->actingAs($user)->post(
            route('reviews.comments.store', $review),
            ['body' => 'コメント機能の自動テストです。']
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'user_id' => $user->id,
            'review_id' => $review->id,
            'body' => 'コメント機能の自動テストです。',
        ]);
    }

    public function test_guest_cannot_post_a_comment(): void
    {
        $user = User::factory()->create();

        $review = Review::create([
            'user_id' => $user->id,
            'title' => 'テストレビュー',
            'body' => '未ログイン投稿テスト用のレビューです。',
            'rating' => 5,
        ]);

        $response = $this->post(
            route('reviews.comments.store', $review),
            ['body' => '未ログインでのコメントです。']
        );

        $response->assertRedirect(route('login'));

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_comment_body_is_required(): void
    {
        $user = User::factory()->create();

        $review = Review::create([
            'user_id' => $user->id,
            'title' => 'テストレビュー',
            'body' => '入力チェックテスト用のレビューです。',
            'rating' => 5,
        ]);

        $response = $this->actingAs($user)->post(
            route('reviews.comments.store', $review),
            ['body' => '']
        );

        $response->assertSessionHasErrors(['body']);

        $this->assertDatabaseCount('comments', 0);
    }
}
