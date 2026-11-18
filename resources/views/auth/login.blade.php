@extends('layouts.app')
@section('judul', 'Login')

@section('isi')
<div style="max-width:420px; margin:0 auto;">
    <h4 class="mb-3">Login</h4>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="email@contoh.com"
                   value="{{ old('email') }}" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-3">
            <label><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <p class="mb-3" style="margin-top:1.25rem;">
        Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</div>
@endsection
