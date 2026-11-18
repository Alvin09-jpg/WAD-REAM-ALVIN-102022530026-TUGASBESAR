@extends('layouts.app')
@section('judul', 'Form Input')

@section('isi')
<div class="row g-4">
    <div class="col-md-6">
        <h4 class="mb-3">Profil Pelanggan</h4>
        <form method="POST" action="{{ route('profil.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Anda"
                       value="{{ old('nama_lengkap') }}" maxlength="100" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@contoh.com"
                       value="{{ old('email') }}" maxlength="100" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="tel" name="no_telepon" class="form-control" placeholder="08xxxxxxxxxx"
                       value="{{ old('no_telepon') }}" maxlength="20" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Profil</button>
        </form>
    </div>

    <div class="col-md-6">
        <h4 class="mb-3">Tambah Alamat</h4>

        @if ($profilList->isEmpty())
            <p class="mb-3" style="color:#64748b;">Belum ada profil. Simpan profil terlebih dahulu sebelum menambah alamat.</p>
        @endif

        <form method="POST" action="{{ route('alamat.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pemilik Alamat</label>
                <select name="id_pelanggan" class="form-control" required @disabled($profilList->isEmpty())>
                    <option value="">-- Pilih profil --</option>
                    @foreach ($profilList as $p)
                        <option value="{{ $p->id }}" @selected(old('id_pelanggan') == $p->id)>
                            {{ $p->nama_lengkap }} ({{ $p->email }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Label Alamat</label>
                <input type="text" name="label" class="form-control" placeholder="Rumah / Kantor / Kost"
                       value="{{ old('label') }}" maxlength="50" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Penerima</label>
                <input type="text" name="penerima" class="form-control" placeholder="Nama penerima paket"
                       value="{{ old('penerima') }}" maxlength="100" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="2" placeholder="Jalan, Kota, Kode Pos" required>{{ old('alamat') }}</textarea>
            </div>
            <button type="submit" class="btn btn-success" @disabled($profilList->isEmpty())>Tambah Alamat</button>
        </form>
    </div>
</div>
@endsection
