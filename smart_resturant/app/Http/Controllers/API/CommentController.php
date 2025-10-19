<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    // جلب كل التعليقات
   public function index()
    {
        return response()->json(Comment::latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment' => 'required|string'  
        ]);

        $comment = Comment::create($validated);

        return response()->json([
            'message' => 'Comment added successfully!',
            'data' => $comment
        ], 201);
    }
}

