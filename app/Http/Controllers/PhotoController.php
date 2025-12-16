<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    // ================== INDEX ==================
    public function index()
    {
        $photos = Photo::with(['album', 'user'])
            ->latest()
            ->get();

        return view('photos.index', compact('photos'));
    }

    // ================== CREATE ==================
    public function create()
    {
        $albums = Album::all();
        return view('photos.create', compact('albums'));
    }

    // ================== STORE ==================
    public function store(Request $request)
    {
        $request->validate([
            'album_id'    => 'required|exists:albums,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // upload foto
        $path = $request->file('photo')->store('photos', 'public');

        Photo::create([
            'album_id'    => $request->album_id,
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'description' => $request->description,
            'image'       => $path, // ✅ BENAR
        ]);

        return redirect()
            ->route('photos.index')
            ->with('success', 'Foto berhasil diupload!');
    }

    // ================== SHOW ==================
    public function show($id)
    {
        $photo = Photo::with(['album', 'user', 'comments.user'])
            ->findOrFail($id);

        return view('photos.show', compact('photo'));
    }

    // ================== EDIT ==================
    public function edit($id)
    {
        $photo  = Photo::findOrFail($id);
        $albums = Album::all();

        return view('photos.edit', compact('photo', 'albums'));
    }

    // ================== UPDATE ==================
    public function update(Request $request, $id)
    {
        $photo = Photo::findOrFail($id);

        $request->validate([
            'album_id'    => 'required|exists:albums,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // jika upload foto baru
        if ($request->hasFile('photo')) {

            // hapus foto lama jika ada
            if ($photo->image && Storage::disk('public')->exists($photo->image)) {
                Storage::disk('public')->delete($photo->image);
            }

            $photo->image = $request->file('photo')->store('photos', 'public');
        }

        // update data
        $photo->update([
            'album_id'    => $request->album_id,
            'title'       => $request->title,
            'description' => $request->description,
            'image'       => $photo->image, // 🔥 WAJIB biar ikut ke-save
        ]);

        return redirect()
            ->route('photos.index')
            ->with('success', 'Foto berhasil diperbarui!');
    }

    // ================== DESTROY ==================
    public function destroy($id)
    {
        $photo = Photo::findOrFail($id);

        if ($photo->image && Storage::disk('public')->exists($photo->image)) {
            Storage::disk('public')->delete($photo->image);
        }

        $photo->delete();

        return redirect()
            ->route('photos.index')
            ->with('success', 'Foto berhasil dihapus!');
    }

    // ================== PHOTO BY ALBUM ==================
    public function photosByAlbum($album_id)
    {
        $album  = Album::findOrFail($album_id);
        $photos = Photo::where('album_id', $album_id)
            ->latest()
            ->get();

        return view('photos.index', compact('album', 'photos'));
    }
}
