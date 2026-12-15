<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyBlog') - MyBlog</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Courier New", Courier, monospace;
            background-color: #6e6f70;
            color: #000000;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }
        header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.5rem;
        }
        nav {
            max-width: 1080px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: #352269;
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            gap: 1.25rem;
        }
        .nav-links a {
            color: #334155;
            text-decoration: none;
            font-weight: 500;
        }
        .nav-links a:hover {
            color: #0f172a;
            text-decoration: underline;
        }
        main {
            max-width: 1080px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
        h1 {
            margin-top: 0;
            margin-bottom: 1.25rem;
            font-size: 1.75rem;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background-color: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }
        input[type="text"],
        input[type="email"],
        select,
        textarea {
            width: 100%;
            padding: 0.55rem 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 0.95rem;
            font-family: inherit;
        }
        textarea {
            min-height: 140px;
            resize: vertical;
        }
        button {
            background-color: #5e8ae9;
            color: #ffffff;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 4px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background-color: #1d4ed8;
        }
        .error {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.3rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }
        th, td {
            text-align: left;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background-color: #f1f5f9;
            font-weight: 600;
        }
        tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('users.index') }}" class="brand">MyBlog</a>
            <div class="nav-links">
                <a href="{{ route('users.index') }}">Users</a>
                <a href="{{ route('blogs.index') }}">Blogs</a>
                <a href="{{ route('blogs.create') }}">New blog</a>
            </div>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
