
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Detail Kendaraan</h3>

    <div class="card">
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $kendaraan->nama_kendaraan }}</p>
            <p><strong>Jenis:</strong> {{ $kendaraan->jenis }}</p>
            <p><strong>Nomor Polisi:</strong> {{ $kendaraan->nomor_polisi }}</p>
            <p><strong>Harga Sewa:</strong>
                Rp{{ number_format($kendaraan->harga_sewa, 0, ',', '.') }}
            </p>
            <p><strong>Status:</strong> {{ $kendaraan->status }}</p>

            <a href="{{ route('kendaraans.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('kendaraans.edit', $kendaraan->id) }}" class="btn btn-warning">
                Edit
            </a>
        </div>
    </div>
</div>
@endsection
