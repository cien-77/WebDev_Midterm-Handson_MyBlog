@extends('layout')

@php
    $renderedBody = $safeBody ?? (class_exists(\App\Support\HtmlSanitizer::class)
        ? \App\Support\HtmlSanitizer::clean($blog->body ?? '')
        : strip_tags($blog->body ?? '', '<p><br><strong><b><em><i><s><del><a><h1><h2><h3><h4><h5><h6><blockquote><ul><ol><li>'));

    $commentUsers = $users ?? \App\Models\User::orderBy('name')->get(['id', 'name']);
    $blogComments = $blog->comments ?? collect();
@endphp

@section('title', $blog->title)

@section('content')
    <style>
        .blog-back-link {
            margin-bottom: 1rem;
        }

        .blog-detail-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        .blog-detail-separator {
            color: #94a3b8;
        }

        .blog-category {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            color: #0f172a;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .blog-tags {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 0.35rem;
        }

        .blog-tag {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            background: #f1f5f9;
            color: #334155;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
        }

        .blog-tag:hover {
            text-decoration: underline;
        }

        .blog-body {
            border-top: 1px solid #e2e8f0;
            padding-top: 1rem;
            overflow-wrap: anywhere;
        }

        .comments-heading {
            margin: 0 0 1rem;
            font-size: 1.35rem;
        }

        .comment-card {
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .comment-meta {
            margin-left: 0.5rem;
            color: #64748b;
            font-size: 0.85rem;
        }

        .empty-comments {
            color: #475569;
        }

        .comment-text {
            margin: 0;
        }

        .required-mark {
            color: #dc2626;
        }
    </style>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('blogs.index') }}" class="btn-primary blog-back-link">← Back to Blogs</a>

    <article class="card">
        <h1>{{ $blog->title }}</h1>

        <div class="blog-detail-meta">
            <span>By <strong>{{ $blog->user->name ?? 'Unknown Author' }}</strong></span>

            @if ($blog->created_at)
                <span class="blog-detail-separator">·</span>
                <span>{{ $blog->created_at->format('M j, Y') }}</span>
            @endif

            @if ($blog->category)
                <span class="blog-detail-separator">·</span>
                <span
                    class="blog-category"
                    style="background-color: {{ $blog->category->color ?? '#e2e8f0' }};"
                >
                    {{ $blog->category->name }}
                </span>
            @endif

            @if ($blog->tags && $blog->tags->isNotEmpty())
                <span class="blog-detail-separator">·</span>
                <span class="blog-tags">
                    @foreach ($blog->tags as $tag)
                        <a href="{{ route('blogs.index', ['tag_id' => $tag->id]) }}" class="blog-tag">
                            #{{ $tag->name }}
                        </a>
                    @endforeach
                </span>
            @endif
        </div>

        <div class="blog-body">
            {!! $renderedBody !!}
        </div>
    </article>

    <hr>

    <section id="comments">
        <h2 class="comments-heading">Comments ({{ $blogComments->count() }})</h2>

        <div class="card">
            <form method="POST" action="{{ route('comments.store', $blog) }}" novalidate>
                @csrf

                <div class="form-group">
                    <label for="user_id">Comment as <span class="required-mark">*</span></label>
                    <select
                        name="user_id"
                        id="user_id"
                        class="@error('user_id') input-error @enderror"
                        required
                    >
                        <option value="">-- Select a user --</option>
                        @foreach ($commentUsers as $user)
                            <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="body">Comment <span class="required-mark">*</span></label>
                    <textarea
                        name="body"
                        id="body"
                        rows="3"
                        maxlength="1000"
                        placeholder="Write your comment (max 1000 characters)..."
                        class="@error('body') input-error @enderror"
                        required
                    >{{ old('body') }}</textarea>
                    @error('body')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit">Post comment</button>
            </form>
        </div>

        @forelse ($blogComments as $comment)
            <div class="card comment-card">
                <div class="comment-header">
                    <div>
                        <strong>{{ $comment->user->name ?? 'Unknown User' }}</strong>
                        @if ($comment->created_at)
                            <span class="comment-meta">{{ $comment->created_at->diffForHumans() }}</span>
                        @endif
                    </div>

                    <button
                        type="button"
                        class="link-delete"
                        data-action="{{ route('comments.destroy', $comment) }}"
                        data-title="Delete comment?"
                        data-message="This comment will be permanently removed. This cannot be undone."
                        data-confirm-text="Delete"
                        onclick="openDeleteDialog(this.dataset)"
                    >
                        Delete
                    </button>
                </div>

                <p class="comment-text">{!! nl2br(e($comment->body)) !!}</p>
            </div>
        @empty
            <p class="empty-comments">No comments yet. Be the first to comment.</p>
        @endforelse
    </section>
@endsection
