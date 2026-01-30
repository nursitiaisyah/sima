<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Fakultas;
use Illuminate\Http\Request;

class FakultasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fakultas = Fakultas::all();
        return view('pages.fakultas.show', compact('fakultas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.fakultas.add');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_fakultas' => 'required|string',
            'nama_fakultas' => 'required|string',
            'dekan' => 'required',
        ], [
            // Pesan error
            'kode_fakultas.required' => 'Kode wajib diisi.',
            'nama_fakultas.required' => 'Nama Fakultas wajin diisi',
            'dekan.required' => 'Dekan wajib diisi',
        ]);

        // Simpan ke database
        Fakultas::create([
            'kode_fakultas' => $request->kode_fakultas,
            'nama_fakultas' => $request->nama_fakultas,
            'dekan' => $request->dekan,
        ]);

        // Redirect kembali ke halaman data dengan pesan sukses
        return redirect('/fakultas')->with('success', 'Data fakultas berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $fakultas = Fakultas::findOrFail($id);
        return view('pages.fakultas.edit', compact('fakultas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode_fakultas' => 'required|string',
            'nama_fakultas' => 'required|string',
            'dekan' => 'required|string',
        ], [
            'kode_fakultas' => 'Kode sudah digunakan',
        ]);

        $fakultas = Fakultas::where('id_fakultas', $id)->firstOrFail();
        $fakultas->update([
            'kode_fakultas' => $request->kode_fakultas,
            'nama_fakultas' => $request->nama_fakultas,
            'dekan' => $request->dekan,
        ]);
        return redirect('/fakultas')->with('success', 'Data fakultas berhasil diperbarui !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $fakultas = Fakultas::where('id_fakultas', $id)->firstOrFail();
        $fakultas->delete();
        return redirect('/fakultas')->with('success', 'Data fakultas berhasil dihapus');
    }
}
