
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー一覧 | beyond Tiger HD SCHOOL REVIEW</title>
    <style>
        /* beyond Tiger HD edit design */
        :root {
            --gold: #b3954f;
            --gold-dark: #80652d;
            --gold-light: #e8ddbf;
            --cream: #f8f6f0;
            --text: #39362f;
            --muted: #817b70;
            --border: #e9e3d5;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue",
                "Hiragino Kaku Gothic ProN", "Noto Sans JP", sans-serif;
            line-height: 1.8;
        }
        body > h1, nav, body > h2, body > h2 + form,
        body > h2 + form + form {
            width: min(900px, calc(100% - 32px));
            margin-left: auto;
            margin-right: auto;
        }
        body > h1 {
            margin-top: 28px;
            margin-bottom: 12px;
            color: var(--gold-dark);
            font-size: 25px;
        }
        nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding: 16px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
        }
        a { color: var(--gold-dark); }
        nav form { margin-left: auto; }
        button {
            padding: 10px 18px;
            border: 1px solid var(--gold);
            border-radius: 8px;
            background: var(--gold);
            color: white;
            font: inherit;
            cursor: pointer;
        }
        nav button {
            background: white;
            color: var(--gold-dark);
        }
        body > h2 {
            margin-top: 32px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--gold-light);
            font-size: 24px;
        }
        body > h2 + form {
            padding: 28px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(57, 54, 47, 0.05);
        }
        body > h2 + form > div { margin-bottom: 22px; }
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }
        input, textarea, select {
            display: block;
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: var(--text);
            font: inherit;
        }
        textarea { resize: vertical; }
        input:focus, textarea:focus, select:focus {
            outline: 2px solid var(--gold-light);
            border-color: var(--gold);
        }
        p { color: #a33; }
        body > h2 + form > a { margin-left: 14px; }
        body > h2 + form + form {
            margin-top: 18px;
            margin-bottom: 40px;
            text-align: right;
        }
        body > h2 + form + form button {
            border-color: #b85b50;
            background: white;
            color: #a33;
        }
        @media (max-width: 600px) {
            body > h1 { font-size: 21px; }
            nav { gap: 8px; }
            nav form { margin-left: 0; }
            body > h2 + form { padding: 18px; }
            body > h2 { font-size: 21px; }
        }
    </style>
</head>
<body>
    <h1>beyond Tiger HD SCHOOL REVIEW</h1>

    <nav>
        <a href="{{ route('reviews.index') }}">レビュー一覧</a> |
        <a href="{{ route('timeline.index') }}">タイムライン</a> |
        <a href="{{ route('reviews.create') }}">レビュー投稿</a> |
        <a href="{{ route('users.index') }}">ユーザー一覧・フォロー</a> |
        <a href="{{ route('favorites.index') }}">お気に入り一覧</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">ログアウト</button>
        </form>
    </nav>

    <h2>ユーザー一覧</h2>
    <p>気になるユーザーをフォローしてみましょう！</p>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @forelse ($users as $user)
        <article>
            <h3>{{ $user->name }}</h3>
            <p>{{ $user->email }}</p>

            @if (in_array($user->id, $followingIds))
                <form action="{{ route('users.unfollow', $user) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">フォロー解除</button>
                </form>
            @else
                <form action="{{ route('users.follow', $user) }}" method="POST">
                    @csrf
                    <button type="submit">フォローする</button>
                </form>
            @endif
        </article>
        <hr>
    @empty
        <p>フォローできるユーザーがまだいません。</p>
    @endforelse
</body>
</html>
