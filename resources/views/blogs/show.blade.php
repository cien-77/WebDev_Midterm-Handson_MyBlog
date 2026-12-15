@php
    $renderedBody = $safeBody ?? (class_exists(\App\Support\HtmlSanitizer::class)
        ? \App\Support\HtmlSanitizer::clean($blog->body ?? '')
        : strip_tags($blog->body ?? '', '<p><br><strong><b><em><i><s><del><a><h1><h2><h3><h4><h5><h6><blockquote><ul><ol><li>'));

    $commentUsers = $users ?? \App\Models\User::orderBy('name')->get(['id', 'name']);
    $blogComments = $blog->comments ?? collect();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $blog->title }} - MyBlog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    {{-- Top Menu --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('blogs.index') }}">MyBlog</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('users.index') }}">Users</a>
                <a class="nav-link active" href="{{ route('blogs.index') }}">Blogs</a>
                @if (\Illuminate\Support\Facades\Route::has('trash.index'))
                    <a class="nav-link" href="{{ route('trash.index') }}">Trash</a>
                @endif
            </div>
        </div>
    </nav>

    <main class="container py-4">
        {{-- Flash Banner --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="mb-3">
            <a href="{{ route('blogs.index') }}" class="text-decoration-none">← Back to Blogs</a>
        </div>

        <article class="mb-5">
            {{-- 1. Blog title --}}
            <h1 class="mb-2">{{ $blog->title }}</h1>

            {{-- 2. Meta line: author, category badge (if any), tags, date --}}
            <div class="d-flex flex-wrap align-items-center gap-2 text-muted small mb-4">
                <span>
                    By <strong class="text-dark">{{ $blog->user->name ?? 'Unknown Author' }}</strong>
                </span>

                @if ($blog->created_at)
                    <span>•</span>
                    <span>{{ $blog->created_at->format('M j, Y') }}</span>
                @endif

                @if ($blog->category)
                    <span>•</span>
                    <span class="badge bg-primary">{{ $blog->category->name }}</span>
                @endif

                @if ($blog->tags && $blog->tags->isNotEmpty())
                    <span>•</span>
                    <div class="d-inline-flex flex-wrap gap-1">
                        @foreach ($blog->tags as $tag)
                            <a href="{{ route('blogs.index', ['tag_id' => $tag->id]) }}"
                               class="badge bg-light text-dark border text-decoration-none">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- 3. Sanitized HTML body --}}
            <div class="blog-body border-top pt-4">
                {!! $renderedBody !!}
            </div>
        </article>

        <hr class="my-5">

        {{-- Comments Section --}}
        <section id="comments">
            {{-- 4. Comments heading --}}
            <h2 class="h4 mb-4">Comments ({{ $blogComments->count() }})</h2>

            {{-- 7, 8, 9. Add Comment Form --}}
            <div class="card mb-4">
                <div class="card-body">
                    <form method="POST" action="{{ route('comments.store', $blog) }}" novalidate>
                        @csrf

                        {{-- TODO Release 2: replace with the logged-in user --}}
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Comment as <span class="text-danger">*</span></label>
                            <select name="user_id"
                                    id="user_id"
                                    class="form-select @error('user_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Select a user --</option>
                                @foreach ($commentUsers as $user)
                                    <option value="{{ $user->id }}" {{ (string) old('user_id') === (string) $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="body" class="form-label">Comment <span class="text-danger">*</span></label>
                            <textarea name="body"
                                      id="body"
                                      rows="3"
                                      maxlength="1000"
                                      class="form-control @error('body') is-invalid @enderror"
                                      placeholder="Write your comment (max 1000 characters)..."
                                      required>{{ old('body') }}</textarea>
                            @error('body')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Post comment</button>
                    </form>
                </div>
            </div>

            {{-- 5 & 6. Comments List (newest first) --}}
            @forelse ($blogComments as $comment)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <strong>{{ $comment->user->name ?? 'Unknown User' }}</strong>
                                @if ($comment->created_at)
                                    <span class="text-muted small ms-2">{{ $comment->created_at->diffForHumans() }}</span>
                                @endif
                            </div>

                            <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteDialog"
                                    data-action="{{ route('comments.destroy', $comment) }}"
                                    data-title="Delete comment?"
                                    data-message="This comment will be permanently removed. This cannot be undone."
                                    data-button="Delete">
                                Delete
                            </button>
                        </div>

                        <p class="mb-0">{!! nl2br(e($comment->body)) !!}</p>
                    </div>
                </div>
            @empty
                <p class="text-muted">No comments yet. Be the first to comment.</p>
            @endforelse
        </section>
    </main>

    {{-- Single reusable delete dialog --}}
    <x-delete-dialog />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>