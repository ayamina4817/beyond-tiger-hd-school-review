
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>タイムライン | beyond Tiger HD SCHOOL REVIEW</title>
    <style>
        :root {
            --gold: #b3954f;
            --gold-dark: #80652d;
            --gold-light: #e8ddbf;
            --cream: #f8f6f0;
            --white: #ffffff;
            --text: #39362f;
            --muted: #817b70;
            --border: #e9e3d5;
            --success-bg: #f1f6ed;
            --success-text: #49633b;
            --error-bg: #fff1ef;
            --error-text: #a33c32;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue",
                "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif;
            line-height: 1.8;
        }

        a {
            color: var(--gold-dark);
            text-decoration: none;
        }

        a:hover {
            opacity: 0.75;
        }

        .site-header {
            padding: 22px 24px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
        }

        .header-inner {
            max-width: 1080px;
            margin: 0 auto;
        }

        .company-name {
            margin: 0;
            color: var(--gold-dark);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.12em;
        }

        .site-title {
            margin: 4px 0 0;
            font-size: clamp(20px, 3vw, 28px);
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .site-title a {
            color: var(--text);
        }

        .site-slogan {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 12px;
            letter-spacing: 0.12em;
        }

        .navigation {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
        }

        .navigation a,
        .logout-button {
            display: inline-block;
            padding: 8px 13px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--white);
            color: var(--text);
            font-size: 13px;
            text-decoration: none;
        }

        .navigation a.current {
            border-color: var(--gold);
            background: #f7f1e3;
            color: var(--gold-dark);
            font-weight: 700;
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            cursor: pointer;
            font-family: inherit;
        }

        .logout-button:hover {
            background: var(--cream);
        }

        .page-container {
            width: min(100% - 32px, 900px);
            margin: 38px auto 64px;
        }

        .page-heading {
            margin-bottom: 26px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--gold-light);
        }

        .eyebrow {
            margin: 0 0 5px;
            color: var(--gold-dark);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.2em;
        }

        .page-heading h2 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 0.04em;
        }

        .page-description {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .notice {
            margin: 0 0 20px;
            padding: 13px 16px;
            border-radius: 8px;
            font-size: 14px;
        }

        .notice.success {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .notice.error {
            background: var(--error-bg);
            color: var(--error-text);
        }

        .timeline-list {
            display: grid;
            gap: 22px;
        }

        .review-card {
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--white);
            box-shadow: 0 4px 16px rgba(71, 59, 35, 0.035);
        }

        .review-card h3 {
            margin: 0 0 12px;
            font-size: 21px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .review-body {
            margin: 0 0 18px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .review-rating {
            margin: 0 0 15px;
            color: var(--gold-dark);
            font-size: 19px;
            letter-spacing: 0.08em;
        }

        .rating-number {
            margin-left: 8px;
            color: var(--muted);
            font-size: 12px;
            letter-spacing: normal;
        }

        .review-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 18px;
            margin-bottom: 18px;
            color: var(--muted);
            font-size: 12px;
        }

        .card-actions {
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border);
        }

        .favorite-button,
        .comment-button {
            display: inline-block;
            padding: 9px 15px;
            border: 1px solid var(--gold);
            border-radius: 6px;
            background: var(--white);
            color: var(--gold-dark);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .favorite-button:hover,
        .comment-button:hover {
            background: #f7f1e3;
        }

        .comments-section {
            margin-top: 20px;
        }

        .comments-section h4 {
            margin: 0 0 14px;
            font-size: 15px;
        }

        .comment-item {
            margin-bottom: 10px;
            padding: 12px 14px;
            border-radius: 7px;
            background: #faf9f5;
        }

        .comment-author {
            margin: 0 0 4px;
            font-size: 13px;
            font-weight: 700;
        }

        .comment-body {
            margin: 0;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            font-size: 14px;
        }

        .comment-date {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .empty-comments {
            color: var(--muted);
            font-size: 13px;
        }

        .comment-form {
            margin-top: 18px;
        }

        .comment-form label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        .comment-form textarea {
            display: block;
            width: 100%;
            min-height: 90px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: #fff;
            color: var(--text);
            font: inherit;
            font-size: 14px;
            resize: vertical;
        }

        .comment-form textarea:focus {
            outline: 2px solid var(--gold-light);
            border-color: var(--gold);
        }

        .comment-button {
            margin-top: 10px;
            border-color: var(--gold-dark);
            background: var(--gold-dark);
            color: var(--white);
        }

        .comment-button:hover {
            background: var(--gold);
            color: var(--white);
        }

        .field-error {
            margin: 6px 0 0;
            color: var(--error-text);
            font-size: 12px;
        }

        .empty-state {
            padding: 40px 24px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--white);
            text-align: center;
        }

        .empty-state p {
            margin: 0;
            color: var(--muted);
        }

        .site-footer {
            padding: 25px 16px;
            border-top: 1px solid var(--border);
            background: var(--white);
            color: var(--muted);
            text-align: center;
            font-size: 11px;
            letter-spacing: 0.06em;
        }

        .site-footer p {
            margin: 3px 0;
        }

        @media (max-width: 600px) {
            .site-header {
                padding: 18px 16px;
            }

            .navigation {
                gap: 6px;
            }

            .navigation a,
            .logout-button {
                padding: 7px 9px;
                font-size: 12px;
            }

            .page-container {
                width: calc(100% - 24px);
                margin-top: 26px;
            }

            .page-heading h2 {
                font-size: 24px;
            }

            .review-card {
                padding: 18px;
            }

            .review-card h3 {
                font-size: 19px;
            }
        }

        /* 先生の見本に合わせたタイムライン */
        .timeline-list {
            position: relative;
            display: grid;
            gap: 26px;
            padding-left: 54px;
        }

        .timeline-list::before {
            content: "";
            position: absolute;
            top: 18px;
            bottom: 18px;
            left: 12px;
            width: 3px;
            border-radius: 3px;
            background: #c9d8f0;
        }

        .timeline-entry {
            position: relative;
            min-width: 0;
        }

        .timeline-point {
            position: absolute;
            top: 16px;
            left: -49px;
            width: 17px;
            height: 17px;
            border: 2px solid #829bc2;
            border-radius: 50%;
            background: var(--white);
        }

        .timeline-date {
            margin: 0 0 8px;
            color: var(--text);
            font-size: 12px;
            line-height: 1.5;
        }

        .timeline-post-button {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 16px;
        }

        .timeline-post-button a {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 6px;
            background: #343b49;
            color: var(--white);
            font-weight: 600;
        }

        .timeline-entry .review-card {
            padding: 18px;
        }

        .timeline-entry .review-meta {
            display: flex;
        }

        .comments-section {
            margin-top: 16px;
            margin-left: 32px;
            padding-left: 14px;
            border-left: 2px solid var(--gold-light);
        }

        .comment-item {
            border: 1px solid var(--border);
            background: #faf9f5;
        }

        @media (max-width: 600px) {
            .timeline-list {
                padding-left: 35px;
            }

            .timeline-list::before {
                left: 8px;
            }

            .timeline-point {
                left: -32px;
                width: 15px;
                height: 15px;
            }

            .timeline-entry .review-card {
                padding: 14px;
            }

            .comments-section {
                margin-left: 10px;
                padding-left: 10px;
            }
        }


        /* レビュー一覧とタイムラインの共通デザイン */
        :root {
            --text: #35332e;
            --muted: #777366;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue",
                "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif;
        }

        .review-card {
            padding: 24px 26px;
            background: var(--white);
            border: 1px solid var(--gold-light);
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(53, 51, 46, .05);
        }

        .review-card h3 {
            color: var(--gold-dark);
        }

        .review-body,
        .comment-body {
            color: var(--gold-dark) !important;
        }

        .review-meta,
        .comment-date,
        .rating-number {
            color: var(--muted);
        }

        .comment-item {
            border: 0;
            border-bottom: 1px solid #eae5d9;
            border-radius: 0;
            background: transparent;
        }

        @media (max-width: 600px) {
            .review-card {
                padding: 14px;
            }
        }


        /* レビュー一覧と文字書式を統一 */
        :root {
            --text: #35332e;
            --muted: #777366;
        }

        body {
            color: var(--text);
        }

        .company-name {
            color: var(--muted);
            font-size: 12px;
            font-weight: 400;
        }

        .site-title a {
            color: var(--gold-dark);
        }

        .site-slogan,
        .page-description,
        .review-meta,
        .comment-date,
        .rating-number,
        .empty-comments {
            color: var(--muted);
        }

        .page-heading h2,
        .review-card h3,
        .comments-section h4,
        .comment-author {
            color: var(--gold-dark);
        }

        .review-card h3 {
            font-weight: 700;
        }

        .review-body,
        .comment-body {
            color: var(--gold-dark) !important;
            font-weight: 400;
        }

        .comment-author {
            font-weight: 600;
        }

    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <p class="company-name">beyond Tiger HD株式会社</p>

            <h1 class="site-title">
                <a href="{{ route('reviews.index') }}">beyond Tiger HD SCHOOL REVIEW</a>
            </h1>

            <p class="site-slogan">可能性を超えていけ！</p>

            <nav class="navigation" aria-label="メインナビゲーション">
                <a href="{{ route('reviews.index') }}">レビュー一覧</a>
                <a href="{{ route('timeline.index') }}" class="current" aria-current="page">タイムライン</a>
                <a href="{{ route('reviews.create') }}">レビュー投稿</a>
                <a href="{{ route('users.index') }}">ユーザー一覧・フォロー</a>
                <a href="{{ route('favorites.index') }}">お気に入り一覧</a>

                <form class="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">ログアウト</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="page-container">
        <section class="page-heading">
            <p class="eyebrow">YOUR COMMUNITY</p>
            <h2>タイムライン</h2>
            <p class="page-description">フォローしているユーザーや自分のレビューをチェックしましょう。</p>
        </section>

        @if (session('success'))
            <div class="notice success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('body'))
            <div class="notice error" role="alert">
                {{ $errors->first('body') }}
            </div>
        @endif

        <div class="timeline-post-button">
            <a href="{{ route('reviews.create') }}">＋ 投稿する</a>
        </div>

        <div class="timeline-list">
            @forelse ($reviews as $review)
                <div class="timeline-entry">
                    <span class="timeline-point" aria-hidden="true"></span>
                    <p class="timeline-date">{{ $review->created_at->format('Y年m月d日 H:i') }}</p>
                    <article class="review-card">
                    <h3>{{ $review->title }}</h3>

                    <p class="review-body">{{ $review->body }}</p>

                    <p class="review-rating" aria-label="評価 {{ $review->rating }} 点、5点満点">
                        @for ($star = 1; $star <= 5; $star++)
                            {{ $star <= $review->rating ? '★' : '☆' }}
                        @endfor
                        <span class="rating-number">{{ $review->rating }} / 5</span>
                    </p>

                    <div class="review-meta">
                        <span>投稿者：{{ $review->user->name ?? 'ゲスト' }}</span>
                    </div>

                    <div class="card-actions">
                        @if ($review->is_favorited)
                            <form action="{{ route('reviews.unfavorite', $review) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="favorite-button" type="submit">★ お気に入り解除</button>
                            </form>
                        @else
                            <form action="{{ route('reviews.favorite', $review) }}" method="POST">
                                @csrf
                                <button class="favorite-button" type="submit">☆ お気に入り登録</button>
                            </form>
                        @endif
                    </div>

                    <section class="comments-section" aria-label="コメント">
                        <h4>コメント</h4>

                        @forelse ($review->comments as $comment)
                            <div class="comment-item">
                                <p class="comment-author">{{ $comment->user->name ?? 'ユーザー' }}</p>
                                <p class="comment-body">{{ $comment->body }}</p>
                                <small class="comment-date">{{ $comment->created_at->format('Y年m月d日 H:i') }}</small>
                            </div>
                        @empty
                            <p class="empty-comments">まだコメントはありません。</p>
                        @endforelse

                        <form class="comment-form" action="{{ route('reviews.comments.store', $review) }}" method="POST">
                            @csrf
                            <label for="comment-{{ $review->id }}">コメントを投稿</label>
                            <textarea
                                id="comment-{{ $review->id }}"
                                name="body"
                                rows="3"
                                maxlength="2000"
                                required
                                placeholder="レビューへの感想を入力してください"
                            >{{ old('body') }}</textarea>
                            @error('body')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                            <button class="comment-button" type="submit">コメント送信</button>
                        </form>
                    </section>
                    </article>
                </div>
            @empty
                <div class="empty-state">
                    <p>まだ表示できるレビューはありません。</p>
                </div>
            @endforelse
        </div>
    </main>

    <footer class="site-footer">
        <p>© beyond Tiger HD株式会社</p>
        <p>beyond Tiger HD SCHOOL REVIEW</p>
    </footer>
</body>
</html>
