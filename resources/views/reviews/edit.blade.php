<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>レビュー編集 | beyond Tiger HD SCHOOL REVIEW</title>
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

    <h2>レビュー編集</h2>

    <form action="{{ route('reviews.update', $review) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="title">タイトル</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $review->title) }}"
                required
                maxlength="255"
            >
            @error('title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="body">レビュー本文</label>
            <textarea id="body" name="body" rows="6" required>{{ old('body', $review->body) }}</textarea>
            @error('body')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="rating">評価（1〜5）</label>
            <select id="rating" name="rating" required>
                <option value="">選択してください</option>
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" @selected(old('rating', $review->rating) == $i)>
                        {{ $i }} / 5
                    </option>
                @endfor
            </select>
            @error('rating')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">変更を保存する</button>
        <a href="{{ route('reviews.index') }}">キャンセル</a>
    </form>

    <form action="{{ route('reviews.destroy', $review) }}"
          method="POST"
          onsubmit="return confirm('このレビューを削除してもよろしいですか？');">
        @csrf
        @method('DELETE')
        <button type="submit">レビューを削除</button>
    </form>

</body>
</html>
