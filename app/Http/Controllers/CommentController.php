<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request, $photoId)
    {
        $request->validate([
            'comment' => 'required|string'
        ]);

        Comment::create([
            'user_id'  => auth()->id(),
            'photo_id' => $photoId,
            'comment'  => $request->comment,
        ]);

        return back();
    }

    public function destroy($id)
    {
        Comment::findOrFail($id)->delete();
        return back();
    }
}
