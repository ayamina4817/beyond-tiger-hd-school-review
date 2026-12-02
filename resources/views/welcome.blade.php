
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'beyond Tiger HD SCHOOL REVIEW') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue", sans-serif;
            background: #f4f7fb;
            color: #243047;
        }

        header {
            background: #17365d;
            color: #fff;
            padding: 20px;
        }

        .header-inner {
            max-width: 1000px;
            margin: 0 auto;
        }

        .company {
            margin: 0 0 6px;
            font-size: 14px;
            letter-spacing: 1px;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
        }

        main {
            max-width: 850px;
            margin: 70px auto;
            padding: 0 20px;
            text-align: center;
        }

        .card {
            padding: 48px 24px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 28px rgba(23, 54, 93, 0.08);
        }

        h2 {
            margin-top: 0;
            font-size: 30px;
            line-height: 1.5;
        }

        .description {
            max-width: 600px;
            margin: 20px auto 32px;
            line-height: 1.9;
            color: #526078;
        }

        .actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .button {
            display: inline-block;
            min-width: 160px;
            padding: 13px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .primary {
            background: #17365d;
            color: #fff;
        }

        .secondary {
            border: 1px solid #17365d;
            color: #17365d;
        }

        footer {
            padding: 24px;
            text-align: center;
            color: #68758a;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            main {
                margin: 35px auto;
            }

            .card {
                padding: 32px 18px;
            }

            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-inner">
            <p class="company">beyond Tiger HD株式会社</p>
            <h1>beyond Tiger HD SCHOOL REVIEW</h1>
        </div>
    </header>

    <main>
        <section class="card">
            <h2>学校のレビューを共有しよう</h2>

            <p class="description">
                学校に関するレビューを投稿・閲覧できるサービスです。<br>
                レビューを通じて情報を共有し、気になる投稿をお気に入りに登録できます。
            </p>

            <div class="actions">
                @auth
                    <a class="button primary" href="{{ route('reviews.index') }}">
                        レビュー一覧へ
                    </a>
                @else
                    <a class="button primary" href="{{ route('login') }}">
                        ログイン
                    </a>

                    <a class="button secondary" href="{{ route('register') }}">
                        新規登録
                    </a>
                @endauth
            </div>
        </section>
    </main>

    <footer>
        &copy; {{ date('Y') }} beyond Tiger HD株式会社
    </footer>
</body>
</html>
