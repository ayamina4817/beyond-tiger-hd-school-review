<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    /**
     * お気に入り一覧を表示する
     */
    public function index(): View
    {
        $favorites = auth()->user()
            ->favorites()
            ->with('review.user')
            ->latest()
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    /**
     * お気に入りに登録する
     */
    public function store(Request $request, Review $review): RedirectResponse
    {
        $request->user()->favorites()->firstOrCreate([
            'review_id' => $review->id,
        ]);

        return redirect()->back()
            ->with('success', 'お気に入りに登録しました！');
    }

    /**
     * お気に入りを解除する
     */
    public function destroy(Request $request, Review $review): RedirectResponse
    {
        $request->user()->favorites()
            ->where('review_id', $review->id)
            ->delete();

        return redirect()->back()
            ->with('success', 'お気に入りを解除しました！');
    }
}