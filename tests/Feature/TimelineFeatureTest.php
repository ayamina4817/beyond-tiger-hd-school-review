<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimelineFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_timeline(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('timeline.index'));

        $response->assertOk();
    }

    public function test_timeline_shows_own_and_followed_users_reviews(): void
    {
        $user = User::factory()->create();
        $followed = User::factory()->create();
        $unfollowed = User::factory()->create();

        $user->following()->attach($followed->id);

        Review::create([
            'user_id' => $user->id,
            'title' => '自分のレビュー',
            'body' => '自分のレビュー本文です。',
            'rating' => 5,
        ]);

        Review::create([
            'user_id' => $followed->id,
            'title' => 'フォロー中のレビュー',
            'body' => 'フォロー中のレビュー本文です。',
            'rating' => 4,
        ]);

        Review::create([
            'user_id' => $unfollowed->id,
            'title' => '未フォローのレビュー',
            'body' => '未フォローのレビュー本文です。',
            'rating' => 3,
        ]);

        $response = $this->actingAs($user)->get(route('timeline.index'));

        $response->assertOk();
        $response->assertSee('自分のレビュー');
        $response->assertSee('フォロー中のレビュー');
        $response->assertDontSee('未フォローのレビュー');
    }

    public function test_guest_cannot_view_timeline(): void
    {
        $response = $this->get(route('timeline.index'));

        $response->assertRedirect(route('login'));
    }
}
