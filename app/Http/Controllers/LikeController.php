<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::where('user_id', Auth::id())->get();
        return view('albums.index', compact('albums'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'nullable'
        ]);

        Album::create([
            'user_id'     => Auth::id(),
            'name'        => $request->name,
            'description' => $request->description
        ]);

        return back()->with('success', 'Album berhasil dibuat!');
    }

    public function destroy($id)
    {
        $album = Album::findOrFail($id);

        if ($album->user_id != Auth::id()) {
            abort(403);
        }

        $album->delete();
        return back()->with('success', 'Album berhasil dihapus.');
    }
}
