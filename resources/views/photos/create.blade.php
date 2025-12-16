@extends('layouts.app')
@section('content')

<a href="{{ route('photos.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

<h3>Upload Foto Baru</h3>

<form method="POST" action="{{ route('photos.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Album</label>
        <select name="album_id" class="form-control" required>
            @foreach($albums as $album)
            <option value="{{ $album->id }}">{{ $album->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Judul Foto</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>File Foto</label>
        <input type="file" name="photo" class="form-control" required>
    </div>

    <button class="btn btn-success">Upload</button>
</form>
@endsection
