<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlbumController extends Controller
{
    public function index()
    {
        // Jika belum login, tampilkan halaman kosong dengan pesan
        if (!Auth::check()) {
            return view('albums.index', [
                'albums' => [],
                'not_logged_in' => true
            ]);
        }

        // Jika login, tampilkan album milik user
        $albums = Album::where('user_id', Auth::id())->get();

        return view('albums.index', [
            'albums' => $albums,
            'not_logged_in' => false
        ]);
    }

    public function store(Request $request)
    {
        // Jika belum login → tolak
        if (!Auth::check()) {
            return back()->with('error', 'Anda belum login, tidak bisa menambahkan album.');
        }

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
        // Jika belum login → tolak
        if (!Auth::check()) {
            return back()->with('error', 'Anda belum login, tidak bisa menghapus album.');
        }

        $album = Album::findOrFail($id);

        if ($album->user_id != Auth::id()) {
            abort(403);
        }

        $album->delete();
        return back()->with('success', 'Album berhasil dihapus.');
    }
}
