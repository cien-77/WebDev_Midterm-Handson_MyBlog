@extends('layout')

@section('title', $blog->title)

@section('content')
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        @if ($blog->category)
            <span
                style="display: inline-block; padding: 0.2rem 0.6rem; font-size: 0.75rem; font-weight: 700; border-radius: 9999px; margin-bottom: 0.65rem; background-color: {{ $blog->category->color ?? '#e2e8f0' }}; color: #0f172a;"
            >
                {{ $blog->category->name }}
            </span>
        @endif

        <h1 style="margin-top: 0;">{{ $blog->title }}</h1>

        <p style="color: #64748b; font-size: 0.9rem;">
            By <strong>{{ $blog->user?->name ?? ($blog->user()->withTrashed()->first()?->name ?? 'Unknown') }}</strong>
            &middot;
            <span>{{ $blog->created_at?->format('M d, Y') }}</span>
        </p>

        @if ($blog->description)
            <p style="font-style: italic; color: #475569;">{{ $blog->description }}</p>
        @endif

        @if ($blog->tags->isNotEmpty())
            <div style="display: flex; flex-wrap: wrap; gap: 0.45rem; margin-top: 0.75rem;">
                @foreach ($blog->tags as $tag)
                    <span class="badge" style="background-color: #f1f5f9; color: #334155;">#{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif

        <div style="margin-top: 1rem;">
            {!! $blog->body !!}
        </div>

        <div style="margin-top: 1.5rem; display: flex; gap: 0.85rem; align-items: center;">
            <a href="{{ route('blogs.edit', $blog) }}">Edit</a>
            <a href="{{ route('blogs.index') }}">Back to Blogs</a>
        </div>
    </div>
@endsection
