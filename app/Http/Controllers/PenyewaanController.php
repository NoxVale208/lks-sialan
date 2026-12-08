<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Penyewaan;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class PenyewaanController extends Controller
{
    public function index()
    {
        $penyewaans = Penyewaan::with(['pelanggan', 'kendaraan'])->get();

        return view('penyewaans.index', compact('penyewaans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $kendaraans = Kendaraan::where('status', 'tersedia')->get();

        return view('penyewaans.create', compact('pelanggans', 'kendaraans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'total_biaya' => 'required|numeric|min:0',
        ]);

        Penyewaan::create($data);

        return redirect()->route('penyewaans.index');
    }

    public function show(Penyewaan $penyewaan)
    {
        return view('penyewaans.show', compact('penyewaan'));
    }

    public function edit(Penyewaan $penyewaan)
    {
        $pelanggans = Pelanggan::all();
        $kendaraans = Kendaraan::all();

        return view('penyewaans.edit', compact(
            'penyewaan',
            'pelanggans',
            'kendaraans'
        ));
    }

    public function update(Request $request, Penyewaan $penyewaan)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'total_biaya' => 'required|numeric|min:0',
        ]);

        $penyewaan->update($data);

        return redirect()->route('penyewaans.index');
    }

    public function destroy(Penyewaan $penyewaan)
    {
        $penyewaan->delete();

        return redirect()->route('penyewaans.index');
    }
}
