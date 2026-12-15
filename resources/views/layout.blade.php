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
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        .page-header h1 {
            margin-bottom: 0;
        }
        .btn-primary {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            padding: 0.55rem 1rem;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
        .btn-cancel {
            display: inline-block;
            margin-left: 0.75rem;
            color: #334155;
            text-decoration: none;
            font-weight: 600;
        }
        .btn-cancel:hover {
            text-decoration: underline;
        }
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 1rem;
            margin-bottom: 1.25rem;
        }
        .filter-bar .search-input {
            flex: 1 1 220px;
            width: auto;
        }
        .filter-bar .status-select {
            width: auto;
            min-width: 170px;
        }
        .reset-link {
            color: #475569;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .reset-link:hover {
            color: #0f172a;
            text-decoration: underline;
        }
        .table-wrap {
            overflow-x: auto;
            border-radius: 6px;
        }
        .actions {
            display: flex;
            gap: 0.85rem;
            align-items: center;
            justify-content: flex-end;
        }
        .link-edit {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .link-edit:hover {
            text-decoration: underline;
        }
        .link-restore,
        .link-delete {
            background: none;
            border: none;
            padding: 0;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
        }
        .link-restore {
            color: #16a34a;
        }
        .link-restore:hover {
            background: none;
            text-decoration: underline;
        }
        .link-delete {
            color: #dc2626;
        }
        .link-delete:hover {
            background: none;
            text-decoration: underline;
        }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .badge-active {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-inactive {
            background-color: #f1f5f9;
            color: #475569;
        }
        .badge-posts {
            background-color: #e0e7ff;
            color: #3730a3;
        }
        .input-error {
            border-color: #dc2626 !important;
        }
        .pagination-wrap {
            margin-top: 1.25rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
        .custom-pagination {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-wrap: wrap;
        }
        .page-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.1rem;
            height: 2.1rem;
            padding: 0 0.55rem;
            background-color: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .page-box:hover:not(.disabled):not(.active) {
            background-color: #f1f5f9;
            border-color: #94a3b8;
        }
        .page-box.active {
            background-color: #5e8ae9;
            border-color: #5e8ae9;
            color: #ffffff;
        }
        .page-box.disabled {
            opacity: 0.45;
            pointer-events: none;
            background-color: #f8fafc;
        }
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            z-index: 1000;
        }
        .modal-backdrop.is-open {
            display: flex;
        }
        .modal-dialog {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        .modal-title {
            margin: 0 0 0.65rem 0;
            font-size: 1.2rem;
            color: #0f172a;
        }
        .modal-message {
            margin: 0 0 1.25rem 0;
            color: #475569;
            font-size: 0.95rem;
        }
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }
        .btn-secondary {
            background-color: #e2e8f0;
            color: #0f172a;
        }
        .btn-secondary:hover {
            background-color: #cbd5e1;
        }
        .btn-danger {
            background-color: #dc2626;
            color: #ffffff;
        }
        .btn-danger:hover {
            background-color: #b91c1c;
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
                <a href="{{ route('trash.index') }}">Trash</a>
            </div>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>

    <div id="delete-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
        <div class="modal-dialog">
            <h2 id="delete-modal-title" class="modal-title">Confirm delete</h2>
            <p id="delete-modal-message" class="modal-message"></p>
            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="closeDeleteDialog()">Cancel</button>
                <form id="delete-modal-form" method="POST" action="" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" id="delete-modal-confirm" class="btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('delete-modal');
            const titleEl = document.getElementById('delete-modal-title');
            const messageEl = document.getElementById('delete-modal-message');
            const formEl = document.getElementById('delete-modal-form');
            const confirmEl = document.getElementById('delete-modal-confirm');

            window.openDeleteDialog = function (data) {
                formEl.action = data.action || '';
                titleEl.textContent = data.title || 'Confirm delete';
                messageEl.textContent = data.message || 'Are you sure you want to proceed?';
                confirmEl.textContent = data.confirmText || 'Delete';
                modal.classList.add('is-open');
            };

            window.closeDeleteDialog = function () {
                modal.classList.remove('is-open');
            };

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    window.closeDeleteDialog();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                    window.closeDeleteDialog();
                }
            });
        })();
    </script>
</body>
</html>
