<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string)$request->input('q', ''));
        $userId =$request->input('user_id');
        $categoryId =$request->input('category_id');

        $blogs = Blog::with(['user', 'category'])
            ->when($q !== '', function ($query) use ($q) {$query->where(function ($subQuery) use ($q) {
                    $subQuery->where('title', 'like', "\%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->when($userId, function ($query,$userId) {
                $query->where('user_id',$userId);
            })
            ->when($categoryId, function ($query,$categoryId) {
                $query->where('category_id',$categoryId);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $users = User::orderBy('name')->get();$categories = Category::orderBy('name')->get();

        return view('blogs.index', compact('blogs', 'users', 'categories', 'q', 'userId', 'categoryId'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();$tags = Tag::orderBy('name')->get();

        return view('blogs.create', compact('users', 'categories', 'tags'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated =$request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $validated['category_id'] =$validated['category_id'] ?? null;
        $validated['body'] = $this->sanitizeHtml($validated['body']);

        $blog = Blog::create($validated);
        $blog->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('blogs.show', $blog)->with('success', 'Blog published');
    }

    public function show(Blog $blog): View
    {
        $blog->load(['user', 'category', 'tags']);

        return view('blogs.show', compact('blog'));
    }

    public function edit(Blog $blog): View
    {
        $blog->load('tags');$users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();$tags = Tag::orderBy('name')->get();

        return view('blogs.edit', compact('blog', 'users', 'categories', 'tags'));
    }

    public function update(Request $request, Blog$blog): RedirectResponse
    {
        $validated =$request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $validated['category_id'] =$validated['category_id'] ?? null;
        $validated['body'] = $this->sanitizeHtml($validated['body']);

        $blog->update($validated);
        $blog->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('blogs.show', $blog)->with('success', 'Blog updated');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog moved to Trash');
    }

    private function sanitizeHtml(string $html): string
    {
        // Remove script/style/embed blocks along with their contents
        $clean = preg_replace(
            '#<(script|style|iframe|object|embed)\b[^>]*>.*?</\1>#is',
            '',
            $html
        ) ?? $html;

        // Strip dangerous event attributes (on*) and javascript:/vbscript: URLs
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/(href|src)\s*=\s*(?:"\s*(?:javascript|vbscript):[^"]*"|\'\s*(?:javascript|vbscript):[^\']*\')/i', '$1="#"', $clean) ?? $clean;

        $allowedTags = '<p><br><b><strong><i><em><u><s><del><ul><ol><li><h2><h3><h4><blockquote><code><pre><a>';
        return strip_tags($clean,$allowedTags);
    }
}
