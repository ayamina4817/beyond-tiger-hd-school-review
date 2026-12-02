<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_favorite_a_review(): void
    {
        $user = User::factory()->create();
        $author = User::factory()->create();

        $review = Review::create([
            'user_id' => $author->id,
            'title' => 'お気に入りテスト',
            'body' => 'お気に入り登録の確認です。',
            'rating' => 5,
        ]);

        $response = $this->actingAs($user)->post(
            route('reviews.favorite', $review)
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'review_id' => $review->id,
        ]);
    }

    public function test_user_cannot_favorite_the_same_review_twice(): void
    {
        $user = User::factory()->create();
        $author = User::factory()->create();

        $review = Review::create([
            'user_id' => $author->id,
            'title' => '重複登録テスト',
            'body' => '二重登録を防ぐテストです。',
            'rating' => 5,
        ]);

        $this->actingAs($user)->post(route('reviews.favorite', $review));
        $this->actingAs($user)->post(route('reviews.favorite', $review));

        $this->assertDatabaseCount('favorites', 1);
    }

    public function test_authenticated_user_can_remove_a_favorite(): void
    {
        $user = User::factory()->create();
        $author = User::factory()->create();

        $review = Review::create([
            'user_id' => $author->id,
            'title' => 'お気に入り解除テスト',
            'body' => '解除できるか確認します。',
            'rating' => 5,
        ]);

        $user->favorites()->create([
            'review_id' => $review->id,
        ]);

        $response = $this->actingAs($user)->delete(
            route('reviews.unfavorite', $review)
        );

        $response->assertRedirect();

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $user->id,
            'review_id' => $review->id,
        ]);
    }
}
