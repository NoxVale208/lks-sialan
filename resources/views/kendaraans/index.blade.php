
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Kendaraan</h3>
        <a href="{{ route('kendaraans.create') }}" class="btn btn-primary">
            + Tambah Kendaraan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kendaraan</th>
                        <th>Jenis</th>
                        <th>Nomor Polisi</th>
                        <th>Harga Sewa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kendaraans as $kendaraan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kendaraan->nama_kendaraan }}</td>
                            <td>{{ $kendaraan->jenis }}</td>
                            <td>{{ $kendaraan->nomor_polisi }}</td>
                            <td>Rp{{ number_format($kendaraan->harga_sewa, 0, ',', '.') }}</td>
                            <td>{{ $kendaraan->status }}</td>
                            <td>
                                <a href="{{ route('kendaraans.show', $kendaraan->id) }}"
                                   class="btn btn-info btn-sm">Detail</a>

                                <a href="{{ route('kendaraans.edit', $kendaraan->id) }}"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('kendaraans.destroy', $kendaraan->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data kendaraan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
