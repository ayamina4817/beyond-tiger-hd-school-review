<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_review(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('reviews.store'), [
            'title' => 'テストレビュー',
            'body' => 'レビュー本文です。',
            'rating' => 5,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reviews', [
            'title' => 'テストレビュー',
            'body' => 'レビュー本文です。',
            'rating' => 5,
            'user_id' => $user->id,
        ]);
    }

    public function test_review_requires_title_body_and_rating(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('reviews.store'), []);

        $response->assertSessionHasErrors(['title', 'body', 'rating']);
    }

    public function test_guest_cannot_create_a_review(): void
    {
        $response = $this->post(route('reviews.store'), [
            'title' => 'テストレビュー',
            'body' => 'レビュー本文です。',
            'rating' => 5,
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_update_their_own_review(): void
    {
        $user = User::factory()->create();

        $review = Review::create([
            'title' => '変更前',
            'body' => '変更前の本文',
            'rating' => 3,
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->put(route('reviews.update', $review), [
            'title' => '変更後',
            'body' => '変更後の本文',
            'rating' => 5,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'title' => '変更後',
            'body' => '変更後の本文',
            'rating' => 5,
            'user_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_delete_their_own_review(): void
    {
        $user = User::factory()->create();

        $review = Review::create([
            'title' => '削除テスト',
            'body' => '削除テスト用の本文',
            'rating' => 3,
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->delete(route('reviews.destroy', $review));

        $response->assertRedirect();
        $this->assertDatabaseMissing('reviews', [
            'id' => $review->id,
        ]);
    }



    public function test_review_body_cannot_exceed_2000_characters(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('reviews.store'), [
            'title' => '文字数制限テスト',
            'body' => str_repeat('あ', 2001),
            'rating' => 5,
        ]);

        $response->assertSessionHasErrors(['body']);

        $this->assertDatabaseMissing('reviews', [
            'title' => '文字数制限テスト',
            'user_id' => $user->id,
        ]);
    }


    public function test_review_body_cannot_exceed_2000_characters_when_updating(): void
    {
        $user = User::factory()->create();

        $review = Review::create([
            'title' => '編集テスト',
            'body' => '元の本文',
            'rating' => 3,
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->put(route('reviews.update', $review), [
            'title' => '編集テスト',
            'body' => str_repeat('あ', 2001),
            'rating' => 5,
        ]);

        $response->assertSessionHasErrors(['body']);

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'title' => '編集テスト',
            'body' => '元の本文',
            'rating' => 3,
        ]);
    }

    public function test_user_cannot_update_another_users_review(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $review = Review::create([
            'title' => '元のタイトル',
            'body' => '元の本文',
            'rating' => 3,
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($otherUser)->put(route('reviews.update', $review), [
            'title' => '不正な変更',
            'body' => '変更された本文',
            'rating' => 1,
        ]);

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'title' => '元のタイトル',
            'body' => '元の本文',
            'rating' => 3,
            'user_id' => $owner->id,
        ]);
    }

    public function test_user_cannot_delete_another_users_review(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $review = Review::create([
            'title' => '削除防止テスト',
            'body' => '所有者以外は削除できない',
            'rating' => 4,
            'user_id' => $owner->id,
        ]);

        $this->actingAs($otherUser)->delete(route('reviews.destroy', $review));

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'title' => '削除防止テスト',
            'user_id' => $owner->id,
        ]);
    }

}
