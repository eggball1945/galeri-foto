@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Album</h2>

        {{-- Tombol Tambah Album --}}
        @auth
            <button 
                class="btn btn-success"
                data-bs-toggle="collapse"
                data-bs-target="#formTambahAlbum"
            >
                + Tambah Album
            </button>
        @endauth
    </div>

    {{-- GUEST --}}
    @guest
        <div class="alert alert-warning">
            Anda belum login. Silakan login untuk menambahkan album.
        </div>

        <a href="{{ route('login') }}" class="btn btn-primary mb-4">
            Login Sekarang
        </a>
    @endguest

    {{-- FORM TAMBAH ALBUM (TERSEMBUNYI) --}}
    @auth
        <div class="collapse mb-5" id="formTambahAlbum">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">
                    Tambah Album
                </div>
                <div class="card-body">
                    <form action="{{ route('albums.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Album</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-success">
                                Simpan Album
                            </button>

                            <button 
                                type="button" 
                                class="btn btn-secondary"
                                data-bs-toggle="collapse"
                                data-bs-target="#formTambahAlbum"
                            >
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endauth

    {{-- LIST ALBUM --}}
    <h4 class="mb-3">Album Anda</h4>

    <div class="row">
        @forelse($albums as $album)
            @php
                $lastPhoto = $album->photos()->latest()->first();
            @endphp

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    {{-- FOTO TERAKHIR --}}
                    @if($lastPhoto)
                        <img 
                            src="{{ asset('storage/' . $lastPhoto->image) }}" 
                            class="card-img-top"
                            style="height:200px; object-fit:cover;"
                        >
                    @else
                        <div 
                            class="d-flex align-items-center justify-content-center bg-light"
                            style="height:200px;"
                        >
                            <span class="text-muted">Belum ada foto</span>
                        </div>
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $album->name }}</h5>
                        <p class="card-text text-muted">
                            {{ $album->description ?? 'Tidak ada deskripsi' }}
                        </p>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('albums.photos', $album->id) }}" 
                           class="btn btn-sm btn-primary">
                            Lihat Foto
                        </a>

                        @auth
                            <form action="{{ route('albums.destroy', $album->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button 
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin hapus album?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        @endauth
                    </div>

                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada album.</p>
        @endforelse
    </div>

</div>
@endsection
