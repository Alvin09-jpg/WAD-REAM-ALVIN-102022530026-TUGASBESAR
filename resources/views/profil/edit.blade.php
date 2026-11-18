@extends('layouts.app')
@section('judul', 'Edit Profil')

@section('isi')
<h4 class="mb-3">Edit Profil Pelanggan</h4>

<form method="POST" action="{{ route('profil.update', $profil->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control"
               value="{{ old('nama_lengkap', $profil->nama_lengkap) }}" maxlength="100" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email', $profil->email) }}" maxlength="100" required>
    </div>
    <div class="mb-3">
        <label class="form-label">No. Telepon</label>
        <input type="tel" name="no_telepon" class="form-control"
               value="{{ old('no_telepon', $profil->no_telepon) }}" maxlength="20" required>
    </div>
    <button type="submit" class="btn btn-warning">Update Profil</button>
</form>
@endsection
