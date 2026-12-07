<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Блог') — {{ config('app.name', 'Блог') }}</title>
    <style>
        :root {
            --bg: #0e1014;
            --surface: #161a21;
            --surface-2: #1c212b;
            --border: #262c38;
            --border-strong: #364051;
            --text: #e8eaed;
            --muted: #98a1b3;
            --accent: #7aa2f7;
            --accent-strong: #a9c2ff;
        }

        * {
            box-sizing: border-box;
        }

        html {
            color-scheme: dark;
        }

        body {
            margin: 0;
            background:
                radial-gradient(1100px 550px at 50% -10%, rgba(122, 162, 247, 0.08), transparent 60%),
                var(--bg);
            background-attachment: fixed;
            color: var(--text);
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
        }

        ::selection {
            background: rgba(122, 162, 247, 0.35);
        }

        a {
            color: var(--accent);
            text-decoration-thickness: 1px;
            text-underline-offset: 2px;
        }

        a:hover {
            color: var(--accent-strong);
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 10;
            border-bottom: 1px solid var(--border);
            background: rgba(14, 16, 20, 0.85);
            backdrop-filter: blur(10px);
            padding: 12px 0;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            color: var(--text);
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.01em;
            text-decoration: none;
        }

        .brand:hover {
            color: var(--text);
        }

        .header-inner nav {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            font-size: 14px;
        }

        .header-inner nav a {
            color: var(--muted);
            text-decoration: none;
        }

        .header-inner nav a:hover {
            color: var(--text);
        }

        main.container {
            padding-top: 28px;
            padding-bottom: 40px;
        }

        h1,
        h2,
        h3 {
            line-height: 1.25;
            letter-spacing: -0.01em;
        }

        h1 {
            font-size: 28px;
        }

        .post-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }

        .card,
        .post-full,
        .form-card,
        .table-wrap,
        .empty-state {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface);
            padding: 16px;
        }

        .post-card {
            display: flex;
            flex-direction: column;
            gap: 8px;
            transition: border-color 0.15s ease, transform 0.15s ease;
        }

        .post-card:hover {
            border-color: var(--border-strong);
            transform: translateY(-2px);
        }

        .post-card h2 {
            margin: 0;
            font-size: 20px;
        }

        .post-card h2 a {
            color: var(--text);
            text-decoration: none;
        }

        .post-card h2 a:hover {
            color: var(--accent);
        }

        .post-card p {
            margin: 0;
        }

        .read-more {
            font-weight: 600;
            text-decoration: none;
        }

        .meta,
        .muted,
        .hint {
            color: var(--muted);
            font-size: 14px;
        }

        .post-full h1 {
            margin-top: 4px;
        }

        .lead {
            font-size: 16px;
            color: #c3cad8;
        }

        .post-body {
            border-top: 1px solid var(--border);
            margin-top: 16px;
            padding-top: 16px;
        }

        .comments-section {
            margin-top: 24px;
        }

        .comment {
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            margin-bottom: 10px;
            padding: 14px;
        }

        .comment-head {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 14px;
        }

        .comment p {
            margin: 0;
        }

        .button,
        .link-button {
            font: inherit;
            cursor: pointer;
        }

        .button {
            display: inline-block;
            border: 1px solid transparent;
            border-radius: 8px;
            background: var(--accent);
            color: #0b0e13;
            font-weight: 600;
            padding: 7px 12px;
            text-decoration: none;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .button:hover {
            background: var(--accent-strong);
            color: #0b0e13;
        }

        .button-small {
            font-size: 13px;
            padding: 4px 9px;
        }

        .button-secondary,
        .button-outline {
            border-color: var(--border-strong);
            background: var(--surface-2);
            color: var(--text);
            font-weight: 500;
        }

        .button-secondary:hover,
        .button-outline:hover {
            border-color: #4a5568;
            background: #232a36;
            color: var(--text);
        }

        .button-outline {
            background: transparent;
        }

        .button-outline:hover {
            background: var(--surface-2);
        }

        .button-danger {
            border-color: rgba(248, 113, 113, 0.45);
            background: rgba(248, 113, 113, 0.1);
            color: #fca5a5;
            font-weight: 500;
        }

        .button-danger:hover {
            border-color: #f87171;
            background: rgba(248, 113, 113, 0.18);
            color: #fecaca;
        }

        .link-button {
            border: 0;
            background: none;
            color: var(--accent);
            padding: 0;
        }

        .link-button:hover {
            color: var(--accent-strong);
            text-decoration: underline;
        }

        .inline {
            display: inline;
        }

        .alert {
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            margin-bottom: 16px;
            padding: 10px 12px;
        }

        .alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .alert-success {
            border-color: rgba(74, 222, 128, 0.4);
            background: rgba(74, 222, 128, 0.08);
            color: #86efac;
        }

        .alert-error {
            border-color: rgba(248, 113, 113, 0.4);
            background: rgba(248, 113, 113, 0.08);
            color: #fca5a5;
        }

        .badge {
            display: inline-block;
            border: 1px solid var(--border-strong);
            border-radius: 999px;
            background: var(--surface-2);
            color: #c3cad8;
            font-size: 12px;
            line-height: 1.6;
            padding: 0 8px;
        }

        .badge-draft {
            border-color: #3a4356;
            background: rgba(148, 163, 184, 0.12);
            color: #cbd5e1;
        }

        .badge-scheduled,
        .badge-pending {
            border-color: rgba(251, 191, 36, 0.4);
            background: rgba(251, 191, 36, 0.1);
            color: #fbbf24;
        }

        .badge-published,
        .badge-approved {
            border-color: rgba(74, 222, 128, 0.4);
            background: rgba(74, 222, 128, 0.1);
            color: #4ade80;
        }

        .badge-rejected {
            border-color: rgba(248, 113, 113, 0.4);
            background: rgba(248, 113, 113, 0.1);
            color: #f87171;
        }

        .badge-info {
            border-color: rgba(122, 162, 247, 0.4);
            background: rgba(122, 162, 247, 0.1);
            color: var(--accent);
        }

        .admin-nav {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .admin-nav a {
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            color: var(--muted);
            padding: 5px 10px;
            text-decoration: none;
            transition: border-color 0.15s ease, color 0.15s ease, background 0.15s ease;
        }

        .admin-nav a:hover {
            border-color: var(--border-strong);
            color: var(--text);
        }

        .admin-nav a.active {
            border-color: rgba(122, 162, 247, 0.5);
            background: rgba(122, 162, 247, 0.12);
            color: var(--accent-strong);
            font-weight: 600;
        }

        .page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .page-head h1 {
            margin: 0;
        }

        .table-wrap {
            overflow-x: auto;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            border-bottom: 1px solid var(--border);
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: var(--surface-2);
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        tbody tr {
            transition: background 0.1s ease;
        }

        tbody tr:hover {
            background: rgba(122, 162, 247, 0.04);
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .table-actions,
        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .table-actions form {
            margin: 0;
        }

        .form-card {
            padding: 20px;
        }

        label {
            display: block;
            margin-bottom: 12px;
            color: #c3cad8;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="datetime-local"],
        textarea {
            display: block;
            width: 100%;
            margin-top: 4px;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            background: #11151b;
            color: var(--text);
            padding: 8px 10px;
            font: inherit;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="datetime-local"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(122, 162, 247, 0.2);
        }

        input[type="checkbox"] {
            accent-color: var(--accent);
        }

        textarea {
            resize: vertical;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }

        .hint {
            margin: -6px 0 12px;
        }

        .auth-card {
            max-width: 400px;
            margin: 0 auto;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .checkbox input {
            width: auto;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px;
            font-size: 14px;
        }

        .pagination .pages {
            display: flex;
            gap: 4px;
        }

        .pagination a,
        .pagination .current {
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--surface);
            padding: 3px 9px;
            text-decoration: none;
        }

        .pagination a:hover {
            border-color: var(--border-strong);
            background: var(--surface-2);
        }

        .pagination .current {
            border-color: var(--accent);
            background: var(--accent);
            color: #0b0e13;
            font-weight: 600;
        }

        .empty-state {
            border-style: dashed;
            color: var(--muted);
            padding: 32px;
            text-align: center;
        }

        .site-footer {
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 13px;
            padding: 20px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('posts.index') }}" class="brand">Блог</a>

            <nav>
                <a href="{{ route('posts.index') }}">Публикации</a>

                @auth
                    <a href="{{ route('admin.posts.index') }}">Управление</a>

                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.comments.index') }}">
                            Модерация
                            @if ($pendingCommentsCount > 0)
                                <span class="badge">{{ $pendingCommentsCount }}</span>
                            @endif
                        </a>
                    @endif

                    <span class="muted">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="link-button">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Войти</a>
                    <a href="{{ route('register') }}">Регистрация</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">Блог на Laravel {{ Illuminate\Foundation\Application::VERSION }}</div>
    </footer>
</body>
</html>
