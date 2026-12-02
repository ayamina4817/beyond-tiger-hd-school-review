
<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // プロフィール
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // レビュー一覧・投稿
    Route::get('/reviews', [ReviewController::class, 'index'])
        ->name('reviews.index');

    Route::get('/reviews/create', [ReviewController::class, 'create'])
        ->name('reviews.create');

    Route::post('/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');

    // レビュー編集・更新・削除
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])
        ->name('reviews.edit');

    Route::put('/reviews/{review}', [ReviewController::class, 'update'])
        ->name('reviews.update');

    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->name('reviews.destroy');

    // タイムライン
    Route::get('/timeline', [ReviewController::class, 'timeline'])
        ->name('timeline.index');

    // コメント投稿
    Route::post('/reviews/{review}/comments', [CommentController::class, 'store'])
        ->name('reviews.comments.store');

    // お気に入り登録・解除
    Route::post('/reviews/{review}/favorite', [FavoriteController::class, 'store'])
        ->name('reviews.favorite');

    Route::delete('/reviews/{review}/favorite', [FavoriteController::class, 'destroy'])
        ->name('reviews.unfavorite');

    // お気に入り一覧
    Route::get('/favorites', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    // フォロー機能
    Route::get('/users', [FollowController::class, 'index'])
        ->name('users.index');

    Route::post('/users/{user}/follow', [FollowController::class, 'store'])
        ->name('users.follow');

    Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])
        ->name('users.unfollow');
});

require __DIR__.'/auth.php';
