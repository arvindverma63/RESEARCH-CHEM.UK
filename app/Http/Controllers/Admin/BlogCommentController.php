<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;

class BlogCommentController extends Controller
{
    public function index()
    {
        $pending  = BlogComment::with('post')->where('is_approved', false)->orderBy('created_at', 'desc')->get();
        $approved = BlogComment::with('post')->where('is_approved', true)->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.blog.comments', compact('pending', 'approved'));
    }

    public function approve(BlogComment $comment)
    {
        $comment->update(['is_approved' => true]);
        return back()->with('success', 'Comment approved.');
    }

    public function destroy(BlogComment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Comment deleted.');
    }
}
