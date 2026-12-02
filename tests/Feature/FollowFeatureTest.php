<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FollowFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_follow_another_user(): void
    {
        $follower = User::factory()->create();
        $followed = User::factory()->create();

        $response = $this->actingAs($follower)->post(
            route('users.follow', $followed)
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('follows', [
            'follower_id' => $follower->id,
            'followed_id' => $followed->id,
        ]);
    }

    public function test_user_cannot_follow_the_same_user_twice(): void
    {
        $follower = User::factory()->create();
        $followed = User::factory()->create();

        $this->actingAs($follower)->post(route('users.follow', $followed));
        $this->actingAs($follower)->post(route('users.follow', $followed));

        $this->assertDatabaseCount('follows', 1);
    }

    public function test_authenticated_user_can_unfollow_another_user(): void
    {
        $follower = User::factory()->create();
        $followed = User::factory()->create();

        $follower->following()->attach($followed->id);

        $response = $this->actingAs($follower)->delete(
            route('users.unfollow', $followed)
        );

        $response->assertRedirect();

        $this->assertDatabaseMissing('follows', [
            'follower_id' => $follower->id,
            'followed_id' => $followed->id,
        ]);
    }
}
