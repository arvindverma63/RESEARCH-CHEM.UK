<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogComment;
use Illuminate\Http\Request;

class BlogCommentController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $post = BlogPost::where('slug', $slug)->where('is_published', true)->firstOrFail();

        $data = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'body'  => 'required|string|max:2000',
        ]);

        $data['blog_post_id'] = $post->id;
        $data['is_approved']  = false;

        BlogComment::create($data);

        return back()->with('comment_success', 'Your comment has been submitted and is awaiting moderation. Thank you!');
    }
}
