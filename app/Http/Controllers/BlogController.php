<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $userId = $request->input('user_id');
        $categoryId = $request->input('category_id');

        $blogs = Blog::with(['user', 'category'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery->where('title', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->when($userId, function ($query, $userId) {
                $query->where('user_id', $userId);
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('blogs.index', compact('blogs', 'users', 'categories', 'q', 'userId', 'categoryId'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('blogs.create', compact('users', 'categories', 'tags'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBlog($request);

        $blog = Blog::create($validated);
        $blog->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('blogs.show', $blog)->with('success', 'Blog published');
    }

    public function show(Blog $blog): View
    {
        $blog->load(['user', 'category', 'tags', 'comments.user']);
        $users = User::orderBy('name')->get();

        return view('blogs.show', compact('blog'));
    }

    public function edit(Blog $blog): View
    {
        $blog->load(['tags', 'user']);
        $users = User::orderBy('name')->get();

        // Keep the current author selectable if they were moved to Trash after authoring the blog.
        if ($blog->user && $blog->user->trashed() && ! $users->contains('id', $blog->user->id)) {
            $users->push($blog->user);
        }

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('blogs.edit', compact('blog', 'users', 'categories', 'tags'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $this->validateBlog($request, $blog);

        $blog->update($validated);
        $blog->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('blogs.show', $blog)->with('success', 'Blog updated');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog moved to Trash');
    }

    /**
     * Restore a soft-deleted blog from Trash.
     */
    public function restore(string|int $id): RedirectResponse
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();

        return redirect()
            ->route('trash.index')
            ->with('success', 'Blog restored');
    }

    /**
     * Permanently delete a trashed blog along with its tag links and comments.
     */
    public function forceDelete(string|int $id): RedirectResponse
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($blog) {
            if (Schema::hasTable('comments') && Schema::hasColumn('comments', 'blog_id')) {
                DB::table('comments')->where('blog_id', $blog->id)->delete();
            }

            $blog->tags()->detach();
            $blog->forceDelete();
        });

        return redirect()
            ->route('trash.index')
            ->with('success', 'Blog permanently deleted');
    }

    private function validateBlog(Request $request, ?Blog $blog = null): array
    {
        $userRule = Rule::exists('users', 'id')->where(function ($query) use ($blog) {
            $query->whereNull('deleted_at');

            if ($blog) {
                $query->orWhere('id', $blog->user_id);
            }
        });

        $validated = $request->validate([
            'user_id' => ['required', $userRule],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $validated['category_id'] = $validated['category_id'] ?? null;
        $validated['body'] = $this->sanitizeHtml($validated['body']);

        return $validated;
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
