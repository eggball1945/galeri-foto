@extends('layouts.app')
@section('content')
<div class="container w-50 mt-5">
    <h3 class="text-center">Login</h3>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Login</button>
        <a href="{{ route('register') }}" class="d-block mt-2">Belum punya akun?</a>
    </form>
</div>
@endsection
