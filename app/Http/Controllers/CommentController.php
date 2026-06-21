<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;


class CommentController extends Controller
{
    
    public function index()
    {
        return Comment::latest()->get();
    }

    // إضافة تعليق
    public function store(Request $request)
    {
        Comment::create([
            'name' => $request->name,
            'comment' => $request->comment
        ]);

        return response()->json(['success' => true]);
    }

    // لايك
    public function like($id)
    {
        $comment = Comment::find($id);
        $comment->likes++;
        $comment->save();

        return response()->json($comment);
    }
}
