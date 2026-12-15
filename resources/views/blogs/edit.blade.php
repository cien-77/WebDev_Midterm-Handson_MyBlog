@extends('layout')

@section('title', 'Edit Blog')

@section('content')
    <style>
        .editor-wrapper {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
            background: #ffffff;
        }

        .editor-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            padding: 0.5rem;
            background: #f8fafc;
            border-bottom: 1px solid #cbd5e1;
        }

        .editor-btn {
            padding: 0.3rem 0.55rem;
            font-size: 0.85rem;
            font-weight: 600;
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            cursor: pointer;
        }

        .editor-btn:hover {
            background: #e2e8f0;
        }

        .editor-area {
            min-height: 220px;
            padding: 0.75rem;
            outline: none;
            line-height: 1.6;
        }

        .editor-area:empty::before {
            content: attr(data-placeholder);
            color: #94a3b8;
        }

        .editor-area blockquote {
            margin: 0.5rem 0;
            padding-left: 0.85rem;
            border-left: 3px solid #94a3b8;
            color: #475569;
        }

        .editor-area ul,
        .editor-area ol {
            padding-left: 1.5rem;
            margin: 0.5rem 0;
        }
    </style>

    <h1>Edit Blog</h1>

    @if ($errors->any())
        <div class="card" style="border-color: #fca5a5; background-color: #fef2f2; color: #991b1b;">
            <strong>Please fix the following errors:</strong>
            <ul style="margin: 0.5rem 0 0 1.25rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form id="blog-form" method="POST" action="{{ route('blogs.update', $blog) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="user_id">Author</label>
                <select id="user_id" name="user_id">
                    <option value="">Select an author</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('user_id', $blog->user_id) == $user->id)>
                            {{ $user->name }}@if ($user->trashed()) (In Trash)@endif
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id">
                    <option value="">No category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $blog->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="title">Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $blog->title) }}"
                    placeholder="Enter blog title"
                >
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Short Description</label>
                <input
                    type="text"
                    id="description"
                    name="description"
                    value="{{ old('description', $blog->description) }}"
                    placeholder="Optional brief summary shown on catalog cards"
                >
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Tags</label>
                @php
                    $selectedTags = old('tags', $blog->tags->pluck('id')->all());
                @endphp
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    @foreach ($tags as $tag)
                        <label style="display: inline-flex; align-items: center; gap: 0.35rem; font-weight: normal; cursor: pointer;">
                            <input
                                type="checkbox"
                                name="tags[]"
                                value="{{ $tag->id }}"
                                @checked(in_array($tag->id, $selectedTags))
                            >
                            <span>{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('tags')
                    <div class="error">{{ $message }}</div>
                @enderror
                @error('tags.*')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            @php
                $initialBody = old('body', $blog->body);
            @endphp

            <div class="form-group">
                <label for="body">Body</label>
                <input type="hidden" id="body" name="body" value="{{ $initialBody }}">

                <div class="editor-wrapper">
                    <div class="editor-toolbar" role="toolbar" aria-label="Formatting toolbar">
                        <button type="button" class="editor-btn" data-cmd="bold" title="Bold"><strong>B</strong></button>
                        <button type="button" class="editor-btn" data-cmd="italic" title="Italic"><em>I</em></button>
                        <button type="button" class="editor-btn" data-cmd="strikeThrough" title="Strikethrough"><s>S</s></button>
                        <button type="button" class="editor-btn" data-cmd="createLink" title="Link">Link</button>
                        <button type="button" class="editor-btn" data-cmd="formatBlock" data-value="H2" title="Heading">H2</button>
                        <button type="button" class="editor-btn" data-cmd="formatBlock" data-value="BLOCKQUOTE" title="Quote">Quote</button>
                        <button type="button" class="editor-btn" data-cmd="insertUnorderedList" title="Bullet list">&bull; List</button>
                        <button type="button" class="editor-btn" data-cmd="insertOrderedList" title="Numbered list">1. List</button>
                        <button type="button" class="editor-btn" data-cmd="undo" title="Undo">Undo</button>
                        <button type="button" class="editor-btn" data-cmd="redo" title="Redo">Redo</button>
                    </div>

                    <div
                        id="editor-area"
                        class="editor-area"
                        contenteditable="true"
                        data-placeholder="Write your blog content..."
                    >{!! $initialBody !!}</div>
                </div>

                @error('body')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <button type="submit">Save changes</button>
                <a href="{{ route('blogs.index') }}">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const form = document.getElementById('blog-form');
            const editor = document.getElementById('editor-area');
            const hiddenBody = document.getElementById('body');
            const buttons = document.querySelectorAll('.editor-btn');

            function syncBody() {
                const raw = editor.innerHTML.trim();
                const isEmpty = raw === '' || raw === '<br>' || raw === '<p><br></p>';
                hiddenBody.value = isEmpty ? '' : editor.innerHTML;
            }

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    editor.focus();
                    const cmd = btn.dataset.cmd;
                    const val = btn.dataset.value || null;

                    if (cmd === 'createLink') {
                        const url = prompt('Enter URL (https://...):', 'https://');
                        if (!url) return;
                        document.execCommand('createLink', false, url.trim());
                    } else {
                        document.execCommand(cmd, false, val);
                    }

                    syncBody();
                });
            });

            editor.addEventListener('input', syncBody);

            form.addEventListener('submit', () => {
                syncBody();
            });

            syncBody();
        })();
    </script>
@endsection
