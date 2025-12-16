@extends('layouts.app')

@section('content')
<div class="text-center mt-5">
    <h1>Selamat Datang di Galeri Foto</h1>
    <p class="mt-3">Silakan login untuk mulai mengupload foto atau melihat galeri.</p>

    @guest
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        <a href="{{ route('register') }}" class="btn btn-success">Register</a>
    @endguest

    @auth
        <a href="{{ route('photos.index') }}" class="btn btn-info">Lihat Semua Foto</a>
    @endauth
</div>
@endsection
