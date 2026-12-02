<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $reviews = Review::with(['user', 'comments.user'])
            ->withExists([
                'favorites as is_favorited' => function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                },
            ])
            ->latest()
            ->get();

        return view('reviews.index', compact('reviews'));
    }

    public function timeline()
    {
        $user = auth()->user();

        $followingIds = $user->following()->pluck('users.id');

        $visibleUserIds = $followingIds->push($user->id)->unique();

        $reviews = Review::with(['user', 'comments.user'])
            ->whereIn('user_id', $visibleUserIds)
            ->withExists([
                'favorites as is_favorited' => function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                },
            ])
            ->latest()
            ->get();

        return view('timeline.index', compact('reviews'));
    }

    public function create()
    {
        return view('reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        $request->user()->reviews()->create($validated);

        return redirect()->route('reviews.index')
            ->with('success', 'レビューを投稿しました！');
    }

    public function edit(Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);

        return view('reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        $review->update($validated);

        return redirect()->route('reviews.index')
            ->with('success', 'レビューを更新しました！');
    }

    public function destroy(Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);

        $review->delete();

        return redirect()->route('reviews.index')
            ->with('success', 'レビューを削除しました！');
    }

}
