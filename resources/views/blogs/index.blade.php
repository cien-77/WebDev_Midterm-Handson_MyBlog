@extends('layout')

@section('title', 'Blogs')

@section('content')
    <style>
        .blogs-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .btn-new-blog {
            display: inline-block;
            padding: 0.55rem 1rem;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-new-blog:hover {
            background-color: #1d4ed8;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: flex-end;
        }

        .filter-field {
            flex: 1 1 180px;
            margin-bottom: 0;
        }

        .filter-actions {
            display: flex;
            gap: 0.65rem;
            align-items: center;
        }

        .blogs-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
        }

        @media (max-width: 900px) {
            .blogs-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .blogs-grid {
                grid-template-columns: 1fr;
            }
        }

        .blog-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 1.15rem;
        }

        .category-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 9999px;
            margin-bottom: 0.65rem;
            color: #0f172a;
        }

        .blog-title {
            font-size: 1.15rem;
            margin: 0 0 0.5rem 0;
        }

        .blog-title a {
            color: #0f172a;
            text-decoration: none;
        }

        .blog-title a:hover {
            text-decoration: underline;
        }

        .blog-desc {
            color: #475569;
            font-size: 0.9rem;
            margin: 0 0 1rem 0;
            word-break: break-word;
        }

        .blog-meta {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 0.65rem;
        }

        .blog-actions {
            display: flex;
            gap: 0.85rem;
            align-items: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 0.65rem;
            font-size: 0.875rem;
        }

        .edit-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .edit-link:hover {
            text-decoration: underline;
        }

        .delete-btn {
            background: none;
            border: none;
            padding: 0;
            color: #dc2626;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
        }

        .delete-btn:hover {
            text-decoration: underline;
        }

        .pagination-wrapper {
            margin-top: 1.5rem;
            display: flex;
            justify-content: center;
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
    </style>

    <div class="blogs-header">
        <h1>Blogs</h1>
        <a href="{{ route('blogs.create') }}" class="btn-new-blog">+ New blog</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <form method="GET" action="{{ route('blogs.index') }}" class="filter-form">
            <div class="form-group filter-field">
                <label for="q">Search</label>
                <input
                    type="text"
                    id="q"
                    name="q"
                    value="{{ $q ?? '' }}"
                    placeholder="Search titles or descriptions..."
                >
            </div>

            <div class="form-group filter-field">
                <label for="user_id">Author</label>
                <select id="user_id" name="user_id">
                    <option value="">All authors</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(($userId ?? '') == $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group filter-field">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(($categoryId ?? '') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit">Filter</button>

                @if (!empty($q) || !empty($userId) || !empty($categoryId))
                    <a href="{{ route('blogs.index') }}">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="blogs-grid">
        @forelse ($blogs as $blog)
            <article class="blog-card">
                <div>
                    @if ($blog->category)
                        <span
                            class="category-badge"
                            style="background-color: {{ $blog->category->color ?? '#e2e8f0' }};"
                        >
                            {{ $blog->category->name }}
                        </span>
                    @endif

                    <h2 class="blog-title">
                        <a href="{{ route('blogs.show', $blog) }}">{{ $blog->title }}</a>
                    </h2>

                    <p class="blog-desc">
                        {{ \Illuminate\Support\Str::limit($blog->description, 90) }}
                    </p>
                </div>

                <div>
                    <div class="blog-meta">
                        By <strong>{{ $blog->user?->name ?? ($blog->user()->withTrashed()->first()?->name ?? 'Unknown') }}</strong>
                        &middot;
                        <span>{{ $blog->created_at?->format('M d, Y') }}</span>
                    </div>

                    <div class="blog-actions">
                        <a href="{{ route('blogs.edit', $blog) }}" class="edit-link">Edit</a>

                        <form
                            method="POST"
                            action="{{ route('blogs.destroy', $blog) }}"
                            onsubmit="return confirm('Move this blog to Trash?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="card" style="grid-column: 1 / -1; margin-bottom: 0;">
                @if (!empty($q) || !empty($userId) || !empty($categoryId))
                    No blogs matched your search or filters.
                @else
                    No blogs found.
                @endif
            </div>
        @endforelse
    </div>

    @if ($blogs->hasPages())
        <div class="pagination-wrapper">
            <nav class="custom-pagination" aria-label="Pagination">
                @if ($blogs->onFirstPage())
                    <span class="page-box disabled" aria-disabled="true">&lt;</span>
                @else
                    <a href="{{ $blogs->previousPageUrl() }}" class="page-box" aria-label="Previous">&lt;</a>
                @endif

                @for ($page = 1; $page <= $blogs->lastPage(); $page++)
                    @if ($page == $blogs->currentPage())
                        <span class="page-box active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $blogs->url($page) }}" class="page-box">{{ $page }}</a>
                    @endif
                @endfor

                @if ($blogs->hasMorePages())
                    <a href="{{ $blogs->nextPageUrl() }}" class="page-box" aria-label="Next">&gt;</a>
                @else
                    <span class="page-box disabled" aria-disabled="true">&gt;</span>
                @endif
            </nav>
        </div>
    @endif
@endsection
