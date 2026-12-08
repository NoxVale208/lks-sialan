
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Edit Kendaraan</h3>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('kendaraans.update', $kendaraan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Kendaraan</label>
                    <input type="text" name="nama_kendaraan"
                           class="form-control"
                           value="{{ old('nama_kendaraan', $kendaraan->nama_kendaraan) }}">
                    @error('nama_kendaraan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis</label>
                    <input type="text" name="jenis"
                           class="form-control"
                           value="{{ old('jenis', $kendaraan->jenis) }}">
                    @error('jenis')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Polisi</label>
                    <input type="text" name="nomor_polisi"
                           class="form-control"
                           value="{{ old('nomor_polisi', $kendaraan->nomor_polisi) }}">
                    @error('nomor_polisi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Sewa</label>
                    <input type="number" name="harga_sewa"
                           class="form-control"
                           value="{{ old('harga_sewa', $kendaraan->harga_sewa) }}">
                    @error('harga_sewa')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('kendaraans.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
