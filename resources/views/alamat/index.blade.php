@extends('layouts.app')
@section('judul', 'Daftar Alamat')

@section('isi')
<form method="GET" action="{{ route('alamat.index') }}" class="mb-4">
    <label class="form-label">Tampilkan alamat milik</label>
    <select name="pelanggan" class="form-control" onchange="this.form.submit()">
        <option value="0">-- Semua profil --</option>
        @foreach ($profilList as $p)
            <option value="{{ $p->id }}" @selected($filter === $p->id)>
                {{ $p->nama_lengkap }} ({{ $p->email }})
            </option>
        @endforeach
    </select>
</form>

@if ($profil)
<div class="mb-4" style="background-color:#f1f5f9; padding:20px; border-radius:8px; border:1px solid #e2e8f0;">
    <h5 class="mb-3" style="color:#1e293b; font-weight:600;">Informasi Akun</h5>
    <div class="row">
        <div class="col-md-4">
            <small style="color:#64748b;">Nama Lengkap</small><br>
            <strong>{{ $profil->nama_lengkap }}</strong>
        </div>
        <div class="col-md-4">
            <small style="color:#64748b;">Email</small><br>
            <strong>{{ $profil->email }}</strong>
        </div>
        <div class="col-md-4">
            <small style="color:#64748b;">No. Telepon</small><br>
            <strong>{{ $profil->no_telepon }}</strong>
        </div>
    </div>
</div>
@endif

<h4 class="mb-3">Direktori Alamat Pengiriman</h4>

<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>Label</th>
            <th>Penerima</th>
            <th>Alamat</th>
            <th>Pemilik</th>
            @if (auth()->user()->isAdmin())
            <th>Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($daftar as $row)
            <tr>
                <td><strong>{{ $row->label }}</strong></td>
                <td>{{ $row->penerima }}</td>
                <td>{{ $row->alamat }}</td>
                <td>
                    {{ $row->pelanggan->nama_lengkap }}<br>
                    <small style="color:#64748b;">{{ $row->pelanggan->email }}</small>
                </td>
                @if (auth()->user()->isAdmin())
                <td>
                    <a href="{{ route('alamat.edit', $row->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('alamat.destroy', $row->id) }}" method="POST" style="display:inline;"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus alamat ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" style="text-align:center; padding:2rem;">
                    Belum ada data alamat pengiriman. Silakan tambah data di menu Form Input.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
