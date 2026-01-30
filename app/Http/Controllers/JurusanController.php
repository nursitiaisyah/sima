<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurusan;
use App\Models\Fakultas;



class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jurusan = Jurusan::with('fakultas')->get();
        return view('pages.jurusan.show', compact('jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mengambil semua data dari tb_fakultas
        $fakultas = Fakultas::all();
        return view('pages.jurusan.add', compact('fakultas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data yang masuk
        $request->validate([
            'kode_jurusan' => 'required|unique:tb_jurusan,kode_jurusan',
            'nama_jurusan' => 'required',
            'id_fakultas' => 'required',
            'kaprodi' => 'required',
        ]);
        // Simpan ke database
        Jurusan::create($request->all());

        return redirect()->route('jurusan.index')->with('success', 'Data Jurusan Berhasil Ditambahkan!');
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
        // Mengambil data jurusan berdasarkan id_jurusan
        $jurusan = Jurusan::findOrFail($id);

        // Mengambil semua data fakultas untuk pilihan di dropdown
        $fakultas = Fakultas::all();

        // Mengirim kedua data ke view
        return view('pages.jurusan.edit', compact('jurusan', 'fakultas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi inputan
        $request->validate([
            'kode_jurusan' => 'required|unique:tb_jurusan,kode_jurusan,' . $id . ',id_jurusan',
            'nama_jurusan' => 'required',
            'id_fakultas' => 'required|exists:tb_fakultas,id_fakultas',
            'kaprodi' => 'required',
        ], [
            'kode_jurusan.unique' => 'Kode sudah digunakan!',
            'id_fakultas.required' => 'Wajib memilih fakultas',
        ]);

        // Cari data yang diupdate
        $jurusan = Jurusan::findOrFail($id);

        // Proses update data ke tabel tb_jurusan
        $jurusan->update([
            'kode_jurusan' => $request->kode_jurusan,
            'nama_jurusan' => $request->nama_jurusan,
            'id_fakultas' => $request->id_fakultas,
            'kaprodi' => $request->kaprodi,
        ]);

        // Redirect kembali ke halaman show dengan pesan sukses
        return redirect('/jurusan')->with('success', 'Data fakultas berhasil diperbarui !');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jurusan = Jurusan::where('id_jurusan', $id)->firstOrFail();
        $jurusan->delete();
        return redirect('/jurusan')->with('success', 'Data jurusan berhasil dihapus');
    }
}
