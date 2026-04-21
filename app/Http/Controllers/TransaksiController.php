<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    // Tampilkan semua data
    public function index()
{
    $data = Transaksi::latest()->get();

    $masuk = Transaksi::where('jenis', 'masuk')->sum('jumlah');
    $keluar = Transaksi::where('jenis', 'keluar')->sum('jumlah');

    $saldo = $masuk - $keluar;

    return view('transaksi.index', compact('data', 'saldo'));
}

    // Form tambah data
    public function create()
    {
        return view('transaksi.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required',
            'jumlah' => 'required|integer',
            'jenis' => 'required|in:masuk,keluar',
            'tanggal' => 'required|date'
        ]);

        Transaksi::create($request->all());

        return redirect('/transaksi')->with('success', 'Data berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $data = Transaksi::findOrFail($id);
        return view('transaksi.edit', compact('data'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'keterangan' => 'required',
            'jumlah' => 'required|integer',
            'jenis' => 'required|in:masuk,keluar',
            'tanggal' => 'required|date'
        ]);

        $data = Transaksi::findOrFail($id);
        $data->update($request->all());

        return redirect('/transaksi')->with('success', 'Data berhasil diupdate');
    }

    // Hapus data
    public function destroy($id)
    {
        $data = Transaksi::findOrFail($id);
        $data->delete();

        return redirect('/transaksi')->with('success', 'Data berhasil dihapus');
    }
}