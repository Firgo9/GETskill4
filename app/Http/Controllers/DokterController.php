<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Spesialis;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    // READ
    public function index()
    {
        $dokter = Dokter::with('spesialis')->get();
        return view('dokter.index', compact('dokter'));
    }

    // CREATE Form
    public function create()
    {
        $spesialis = Spesialis::all();
        return view('dokter.create', compact('spesialis'));
    }

    // CREATE Action
    public function store(Request $request)
    {
        $request->validate([
            'nama_dokter' => 'required',
            'telepon' => 'required',
            'id_spesialis' => 'required'
        ]);

        Dokter::create($request->all());
        return redirect('/')->with('sukses', 'Data dokter berhasil ditambahkan!');
    }

    // UPDATE Form
    public function edit($id)
    {
        $dokter = Dokter::findOrFail($id);
        $spesialis = Spesialis::all();
        return view('dokter.edit', compact('dokter', 'spesialis'));
    }

    // UPDATE Action
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_dokter' => 'required',
            'telepon' => 'required',
            'id_spesialis' => 'required'
        ]);

        $dokter = Dokter::findOrFail($id);
        $dokter->update($request->all());
        return redirect('/')->with('sukses', 'Data dokter berhasil diperbarui!');
    }

    // DELETE
    public function destroy($id)
    {
        $dokter = Dokter::findOrFail($id);
        $dokter->delete();
        return redirect('/')->with('sukses', 'Data dokter berhasil dihapus!');
    }
}
