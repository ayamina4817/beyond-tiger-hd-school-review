
<nav>
    <a href="{{ route('reviews.index') }}">レビュー一覧</a>
    <a href="{{ route('timeline.index') }}">タイムライン</a>
    <a href="{{ route('reviews.create') }}">レビュー投稿</a>
    <a href="{{ route('users.index') }}">ユーザー一覧・フォロー</a>
    <a href="{{ route('favorites.index') }}">お気に入り一覧</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">ログアウト</button>
    </form>
</nav>
