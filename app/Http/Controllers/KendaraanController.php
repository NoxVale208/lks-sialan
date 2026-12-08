<?php

namespace App\Http\Controllers;
use App\Models\Kendaraan;


use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $kendaraans = Kendaraan::all();
        return view('kendaraans.index', compact('kendaraans'));
    }

    public function create()
    {
        return view('kendaraans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kendaraan'=> 'required|string|max:225',
            'jenis'=> 'required|string|max:225',
            'no_polisi'=> 'required|string|max:255',
            'harga_sewa' => 'required|numeric|min:0'
        ]);

        Kendaraan::create($request->all());
        return redirect()->route('kendaraans.index');
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('kendaraans.edit', compact('kendaraan'));
    }

    public function update(request $request, Kendaraan $kendaraan)
    {
        $request->validate([
            'nama_kendaraan'=> 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'no_polisi'=> 'required|string|max:255',
            'harga_sewa'=> 'required|numeric|min:0'
        ]);

        $kendaraan->update($request->all());
        return redirect()->route('kendaraans.index');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();
        return redirect()->route('kendaraans.index');
    }

    public function show(Kendaraan $kendaraan)
    {
        return view('kendaraans.show', compact('kendaraan'));
    }

}


