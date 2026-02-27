<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;
class CommentController extends Controller
{

public function store(Request $request, Post $post)
    {
        $comment = new Comment();
        $comment->content = $request;
        $comment->author_id = id();
        $post->comments()->save($comment);

        return back();
    }
}
