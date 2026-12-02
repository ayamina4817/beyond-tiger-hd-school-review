
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>レビュー一覧 | beyond Tiger HD SCHOOL REVIEW</title>

    <style>

        * { box-sizing: border-box; }
        :root {
            --gold: #b3954f;
            --gold-dark: #80652d;
            --gold-light: #e8ddbf;
            --cream: #f8f6f0;
            --text: #625A4D;
            --muted: #766B59;
            --white: #fff;
        }
        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue",
                "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif;
            line-height: 1.7;
        }
        a { color: var(--gold-dark); }
        button, textarea { font: inherit; }
        button {
            cursor: pointer;
            border: 1px solid var(--gold);
            border-radius: 6px;
            padding: 9px 14px;
            background: var(--white);
            color: var(--gold-dark);
        }
        button:hover { background: #f2ead7; }
        .site-header {
            padding: 24px 20px 18px;
            text-align: center;
            background: var(--white);
            border-bottom: 2px solid var(--gold);
        }
        .company-name {
            margin: 0 0 6px;
            color: var(--muted);
            font-size: 12px;
            letter-spacing: 2px;
        }
        .site-header h1 {
            margin: 0;
            color: var(--gold-dark);
            font-size: clamp(20px, 3vw, 28px);
            letter-spacing: 1px;
        }
        .site-nav {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px 22px;
            padding: 14px 20px;
            background: var(--white);
            border-bottom: 1px solid var(--gold-light);
        }
        .site-nav a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .site-nav form { margin: 0; }
        .logout-button { padding: 6px 12px; }
        .page-main {
            width: min(1080px, calc(100% - 32px));
            margin: 34px auto 60px;
        }
        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 32px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--gold-light);
        }
        .page-heading h2 {
            margin: 0;
            color: var(--gold-dark);
            font-size: 28px;
        }
        .page-heading p { margin: 5px 0 0; color: var(--muted); }
        .post-button {
            flex-shrink: 0;
            display: inline-block;
            padding: 10px 18px;
            border-radius: 7px;
            background: var(--gold-dark);
            color: white;
            text-decoration: none;
            font-weight: 700;
        }
        .post-button:hover { background: var(--gold); }
        .notice, .form-error {
            padding: 12px 16px;
            border-radius: 6px;
            background: #fff;
            margin: 14px 0;
        }
        .form-error { color: #a22; }
        .timeline-list { position: relative; }
        .timeline-list::before {
            content: "";
            position: absolute;
            top: 8px;
            bottom: 24px;
            left: 164px;
            width: 2px;
            background: var(--gold-light);
        }
        .timeline-item {
            display: grid;
            grid-template-columns: 140px 24px minmax(0, 1fr);
            column-gap: 12px;
            align-items: start;
            margin-bottom: 28px;
        }
        .timeline-date {
            padding-top: 20px;
            text-align: right;
            color: var(--muted);
            font-size: 13px;
            overflow-wrap: anywhere;
        }
        .timeline-marker {
            position: relative;
            z-index: 1;
            width: 14px;
            height: 14px;
            margin: 26px auto 0;
            border: 3px solid var(--gold);
            border-radius: 50%;
            background: var(--cream);
        }
        .review-card {
            min-width: 0;
            padding: 24px 26px;
            background: var(--white);
            border: 1px solid var(--gold-light);
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(53, 51, 46, .05);
        }
        .review-title {
            margin: 0 0 12px;
            color: var(--gold-dark);
            font-size: 21px;
            line-height: 1.5;
        }
        .review-body { margin: 0 0 16px; overflow-wrap: anywhere; color: var(--gold-dark) !important; }
        .review-rating {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 12px;
        }
        .stars { color: var(--gold); font-size: 22px; letter-spacing: 2px; }
        .rating-number { color: var(--muted); font-size: 14px; }
        .review-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 18px;
            padding-top: 12px;
            border-top: 1px solid #eee8da;
            color: var(--muted);
            font-size: 13px;
        }
        .review-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }
        .review-actions form, .favorite-form { margin: 12px 0 0; }
        .comments {
            margin-top: 22px;
            padding: 18px;
            background: #faf9f5;
            border-radius: 8px;
            border-left: 3px solid var(--gold-light);
        }
        .comments h3 {
            margin: 0 0 12px;
            font-size: 16px;
            color: var(--gold-dark);
        }
        .comment-item {
            padding: 10px 0;
            border-bottom: 1px solid #eae5d9;
        }
        .comment-body { margin: 0 0 4px; overflow-wrap: anywhere; color: var(--gold-dark) !important; }
        .comment-date { color: var(--muted); font-size: 12px; }
        .empty-comments, .empty-reviews { color: var(--muted); }
        .comment-form { display: grid; gap: 8px; margin-top: 16px; }
        .comment-form label { font-weight: 600; }
        .comment-form textarea {
            width: 100%;
            min-height: 76px;
            padding: 10px;
            border: 1px solid #d8d0bd;
            border-radius: 6px;
            background: white;
        }
        .comment-form button { justify-self: start; }
        .site-footer {
            padding: 22px;
            text-align: center;
            color: var(--muted);
            background: var(--white);
            border-top: 1px solid var(--gold-light);
            font-size: 13px;
        }
        @media (max-width: 680px) {
            .page-main { width: calc(100% - 24px); margin-top: 22px; }
            .page-heading { align-items: flex-start; }
            .page-heading h2 { font-size: 23px; }
            .page-heading p { font-size: 13px; }
            .post-button { padding: 8px 11px; font-size: 13px; }
            .timeline-list::before { left: 7px; }
            .timeline-item {
                grid-template-columns: 16px minmax(0, 1fr);
                column-gap: 10px;
                row-gap: 4px;
            }
            .timeline-date {
                grid-column: 2;
                grid-row: 1;
                padding: 0;
                text-align: left;
                font-size: 12px;
            }
            .timeline-marker {
                grid-column: 1;
                grid-row: 1 / span 2;
                margin: 5px 0 0;
            }
            .review-card {
                grid-column: 2;
                grid-row: 2;
                padding: 18px 15px;
            }
            .review-title { font-size: 18px; }
            .stars { font-size: 19px; }
            .comments { padding: 13px; }
        }

    </style>
</head>

<body>
    <header class="site-header">
        <p class="company-name">beyond Tiger HD株式会社</p>
        <h1>beyond Tiger HD SCHOOL REVIEW</h1>
    </header>

    <nav class="site-nav" aria-label="メインナビゲーション">
        <a href="{{ route('reviews.index') }}">レビュー一覧</a>
        <a href="{{ route('timeline.index') }}">タイムライン</a>
        <a href="{{ route('reviews.create') }}">レビュー投稿</a>
        <a href="{{ route('users.index') }}">ユーザー一覧・フォロー</a>
        <a href="{{ route('favorites.index') }}">お気に入り一覧</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit">ログアウト</button>
        </form>
    </nav>

    <main class="page-main">
        <section class="page-heading">
            <div>
                <h2>レビュー一覧</h2>
                <p>投稿されたすべてのレビューを表示しています。</p>
            </div>
            <a class="post-button" href="{{ route('reviews.create') }}">＋ レビューを投稿する</a>
        </section>

        @if (session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif

        @if ($errors->has('body'))
            <p class="form-error" role="alert">{{ $errors->first('body') }}</p>
        @endif

        <div class="timeline-list">
        @forelse ($reviews as $review)
            <div class="timeline-item">
                <time class="timeline-date" datetime="{{ optional($review->created_at)->toIso8601String() }}">
                    {{ optional($review->created_at)->format('Y年m月d日 H:i') ?? '日時未設定' }}
                </time>
                <span class="timeline-marker" aria-hidden="true"></span>
                <article class="review-card">
                <h3 class="review-title">{{ $review->title }}</h3>

                <p class="review-body">{{ $review->body }}</p>

                <p class="review-rating">
                    <span class="stars"
                          role="img"
                          aria-label="5点満点中{{ $review->rating }}点">
                        @for ($star = 1; $star <= 5; $star++)
                            {{ $star <= $review->rating ? '★' : '☆' }}
                        @endfor
                    </span>
                    <span class="rating-number">
                        {{ $review->rating }} / 5
                    </span>
                </p>

                <div class="review-meta">
                    <span>投稿者：{{ $review->user->name ?? 'ゲスト' }}</span>
                    <span>投稿日：{{ $review->created_at->format('Y年m月d日 H:i') }}</span>
                </div>

                @if ($review->user_id === auth()->id())
                    <div class="review-actions">
                        <a href="{{ route('reviews.edit', $review) }}">レビューを編集</a>

                        <form action="{{ route('reviews.destroy', $review) }}"
                              method="POST"
                              onsubmit="return confirm('このレビューを削除してもよろしいですか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">レビューを削除</button>
                        </form>
                    </div>
                @endif

                @if ($review->is_favorited)
                    <form class="favorite-form"
                          action="{{ route('reviews.unfavorite', $review) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">★ お気に入り解除</button>
                    </form>
                @else
                    <form class="favorite-form"
                          action="{{ route('reviews.favorite', $review) }}"
                          method="POST">
                        @csrf
                        <button type="submit">☆ お気に入り登録</button>
                    </form>
                @endif

                <section class="comments" aria-label="コメント">
                    <h3>コメント</h3>

                    @forelse ($review->comments as $comment)
                        <div class="comment-item">
                            <p class="comment-body">
                                {{ $comment->user->name ?? 'ユーザー' }}：
                                {{ $comment->body }}
                            </p>
                            <small class="comment-date">
                                {{ $comment->created_at->format('Y年m月d日 H:i') }}
                            </small>
                        </div>
                    @empty
                        <p class="empty-comments">まだコメントはありません。</p>
                    @endforelse

                    <form class="comment-form"
                          action="{{ route('reviews.comments.store', $review) }}"
                          method="POST">
                        @csrf

                        <label for="comment-{{ $review->id }}">
                            コメントを投稿
                        </label>

                        <textarea
                            id="comment-{{ $review->id }}"
                            name="body"
                            rows="3"
                            maxlength="2000"
                            required
                        >{{ old('body') }}</textarea>

                        @error('body')
                            <p class="form-error">{{ $message }}</p>
                        @enderror

                        <button type="submit">コメント送信</button>
                    </form>
                </section>
                </article>
            </div>
        @empty
            <p class="empty-reviews">まだレビューはありません。</p>
        @endforelse
        </div>
    </main>

    <footer class="site-footer">
        &copy; {{ date('Y') }} beyond Tiger HD株式会社
    </footer>
</body>
</html>
