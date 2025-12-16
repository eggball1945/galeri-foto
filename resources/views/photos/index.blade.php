@extends('layouts.app')

@section('content')
<div class="container">

    <a href="{{ route('home') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Semua Foto</h3>
        <a href="{{ route('photos.create') }}" class="btn btn-primary">
            Upload Foto
        </a>
    </div>

    <div class="row">
        @forelse($photos as $photo)
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm h-100">

                    <img 
                        src="{{ asset('storage/' . $photo->image) }}"
                        class="card-img-top"
                        style="height:200px; object-fit:cover;"
                        alt="{{ $photo->title }}"
                    >

                    <div class="card-body text-center">
                        <h6 class="card-title mb-2">{{ $photo->title }}</h6>

                        <div class="d-flex justify-content-center gap-2">

                            <a 
                                href="{{ route('photos.show', $photo->id) }}" 
                                class="btn btn-sm btn-info"
                            >
                                Lihat
                            </a>

                            {{-- Tombol Hapus hanya pemilik --}}
                            @auth
                                @if($photo->user_id === auth()->id())
                                    <form 
                                        action="{{ route('photos.destroy', $photo->id) }}" 
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            @endauth

                        </div>
                    </div>

                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada foto.</p>
        @endforelse
    </div>

</div>
@endsection
