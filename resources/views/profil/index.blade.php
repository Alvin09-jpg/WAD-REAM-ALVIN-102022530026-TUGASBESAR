@extends('layouts.app')
@section('judul', 'Daftar Profil')

@section('isi')
<h4 class="mb-3">Daftar Profil Pelanggan</h4>

<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>No. Telepon</th>
            <th>Alamat</th>
            @if (auth()->user()->isAdmin())
            <th>Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($daftar as $p)
            <tr>
                <td><strong>{{ $p->nama_lengkap }}</strong></td>
                <td>{{ $p->email }}</td>
                <td>{{ $p->no_telepon }}</td>
                <td>
                    <a href="{{ route('alamat.index', ['pelanggan' => $p->id]) }}">{{ $p->alamat_count }} alamat</a>
                </td>
                @if (auth()->user()->isAdmin())
                <td>
                    <a href="{{ route('profil.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('profil.destroy', $p->id) }}" method="POST" style="display:inline;"
                          onsubmit="return confirm('Hapus profil ini? {{ $p->alamat_count }} alamat milik profil ini juga akan ikut terhapus permanen.')">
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
                    Belum ada profil. Silakan tambah data di menu Form Input.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
