@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h2>Dashboard RentalKu</h2>
        <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Data Kendaraan</h5>
                    <p>Kelola data kendaraan rental.</p>
                    <a href="{{ route('kendaraans.index') }}"
                       class="btn btn-primary">Lihat Kendaraan</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Data Pelanggan</h5>
                    <p>Kelola data pelanggan.</p>
                    <a href="{{ route('pelanggans.index') }}"
                       class="btn btn-primary">Lihat Pelanggan</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Data Penyewaan</h5>
                    <p>Kelola transaksi penyewaan.</p>
                    <a href="{{ route('penyewaans.index') }}"
                       class="btn btn-primary">Lihat Penyewaan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
