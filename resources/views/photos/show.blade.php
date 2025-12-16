@extends('layouts.app')

@section('content')
<div class="container">

    <a href="{{ route('photos.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <h3>{{ $photo->title }}</h3>

    <img 
        src="{{ asset('storage/' . $photo->image) }}" 
        class="img-fluid rounded mb-3"
    >

    <p>{{ $photo->description }}</p>
    <p>
        <strong>Album:</strong> {{ $photo->album->name }}
    </p>

    <hr>

    <h5>Komentar</h5>

    @forelse($photo->comments as $comment)
        <div class="border rounded p-2 mb-2 d-flex justify-content-between">
            <div>
                <strong>{{ $comment->user->name }}</strong><br>
                {{ $comment->comment }}
            </div>

            @if(auth()->id() === $comment->user_id)
                <form 
                    action="{{ route('comments.destroy', $comment->id) }}" 
                    method="POST"
                    onsubmit="return confirm('Hapus komentar ini?')"
                >
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            @endif
        </div>
    @empty
        <p class="text-muted">Belum ada komentar.</p>
    @endforelse

    @auth
        <form method="POST" action="{{ route('comments.store', $photo->id) }}">
            @csrf
            <textarea 
                name="comment" 
                class="form-control mb-2" 
                rows="3"
                placeholder="Tulis komentar..."
                required
            ></textarea>
            <button class="btn btn-primary">Kirim</button>
        </form>
    @else
        <p class="mt-3">
            <a href="{{ route('login') }}">Login</a> untuk menulis komentar.
        </p>
    @endauth

</div>
@endsection
