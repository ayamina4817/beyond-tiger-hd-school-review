<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FollowController extends Controller
{
    public function index(): View
    {
        $currentUser = auth()->user();

        $followingIds = $currentUser->following()
            ->pluck('users.id')
            ->all();

        $users = User::where('id', '!=', $currentUser->id)
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users', 'followingIds'));
    }

    public function store(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return redirect()->back()
                ->with('error', '自分自身はフォローできません。');
        }

        $request->user()->following()
            ->syncWithoutDetaching([$user->id]);

        return redirect()->back()
            ->with('success', $user->name . 'さんをフォローしました！');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $request->user()->following()->detach($user->id);

        return redirect()->back()
            ->with('success', $user->name . 'さんのフォローを解除しました。');
    }
}
