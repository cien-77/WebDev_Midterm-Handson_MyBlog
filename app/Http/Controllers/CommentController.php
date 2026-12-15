<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Blog $blog): RedirectResponse
    {
        $blog->comments()->create($request->validated());

        return redirect(route('blogs.show', $blog) . '#comments')
            ->with('success', 'Comment posted');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $blogId = $comment->blog_id;
        $comment->delete();

        return redirect(route('blogs.show', $blogId) . '#comments')
            ->with('success', 'Comment deleted.');
    }
}