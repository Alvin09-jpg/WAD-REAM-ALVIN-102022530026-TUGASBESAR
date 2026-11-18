@extends('layouts.app')
@section('judul', 'Register')

@section('isi')
<div style="max-width:420px; margin:0 auto;">
    <h4 class="mb-3">Daftar Akun</h4>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" placeholder="Nama Anda"
                   value="{{ old('name') }}" maxlength="100" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="email@contoh.com"
                   value="{{ old('email') }}" maxlength="100" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password (min. 6 karakter)</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Ulangi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>

    <p class="mb-3" style="margin-top:1.25rem;">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
    </p>
</div>
@endsection
