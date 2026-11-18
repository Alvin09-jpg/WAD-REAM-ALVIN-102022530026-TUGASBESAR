@extends('layouts.app')
@section('judul', 'Edit Alamat')

@section('isi')
<h4 class="mb-3">Edit Data Alamat</h4>

<form method="POST" action="{{ route('alamat.update', $alamat->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Pemilik Alamat</label>
        <select name="id_pelanggan" class="form-control" required>
            @foreach ($profilList as $p)
                <option value="{{ $p->id }}" @selected(old('id_pelanggan', $alamat->id_pelanggan) == $p->id)>
                    {{ $p->nama_lengkap }} ({{ $p->email }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Label Alamat</label>
        <input type="text" name="label" class="form-control"
               value="{{ old('label', $alamat->label) }}" maxlength="50" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nama Penerima</label>
        <input type="text" name="penerima" class="form-control"
               value="{{ old('penerima', $alamat->penerima) }}" maxlength="100" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Alamat Lengkap</label>
        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $alamat->alamat) }}</textarea>
    </div>
    <button type="submit" class="btn btn-warning">Update Alamat</button>
</form>
@endsection
