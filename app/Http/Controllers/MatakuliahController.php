<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matakuliah;
use App\Models\Jurusan;


class MatakuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // Mengambil semua matakuliah beserta data jurusannya
        $matakuliah = Matakuliah::with('jurusan')->get();
        return view('pages.matakuliah.show', compact('matakuliah'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusan = Jurusan::all();
        return view('pages.matakuliah.add', compact('jurusan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_mk' => 'required|unique:tb_matakuliah,kode_mk|max:10',
            'nama_mk' => 'required|max:150',
            'sks' => 'required|numeric',
            'semester' => 'required|numeric',
            'id_jurusan' => 'nullable|exists:tb_jurusan,id_jurusan',
        ], [
            'kode_mk.required' => 'Kode mata kuliah wajib diisi.',
            'kode_mk.unique' => 'Kode mata kuliah sudah terdaftar.',
            'nama_mk.required' => 'Nama mata kuliah wajib diisi.',
            'sks.required' => 'Jumlah SKS wajib diisi.',
            'semester.required' => 'Semester wajib diisi.',
        ]);

        // Simpan ke database
        Matakuliah::create([
            'kode_mk' => $request->kode_mk,
            'nama_mk' => $request->nama_mk,
            'sks' => $request->sks,
            'semester' => $request->semester,
            'id_jurusan' => $request->id_jurusan,
        ]);

        return redirect('/matakuliah')->with('success', 'Data mahasiswa berhasil ditambahkan!');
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
        $matakuliah = Matakuliah::findOrFail($id);
        $jurusan = Jurusan::all();

        return view('pages.matakuliah.edit', compact('matakuliah', 'jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            // 'unique:tabel,kolom,kecuali_id,nama_primary_key'
            'kode_mk' => 'required|max:10|unique:tb_matakuliah,kode_mk,' . $id . ',id_matakuliah',
            'nama_mk' => 'required|max:150',
            'sks' => 'required|numeric',
            'semester' => 'required|numeric',
            'id_jurusan' => 'nullable|exists:tb_jurusan,id_jurusan',
        ], [
            'kode_mk.required' => 'Kode mata kuliah wajib diisi.',
            'kode_mk.unique' => 'Kode mata kuliah sudah terdaftar.',
            'nama_mk.required' => 'Nama mata kuliah wajib diisi.',
        ]);

        $matakuliah = Matakuliah::where('id_matakuliah', $id)->firstOrFail();

        $matakuliah->update([
            'kode_mk' => $request->kode_mk,
            'nama_mk' => $request->nama_mk,
            'sks' => $request->sks,
            'semester' => $request->semester,
            'id_jurusan' => $request->id_jurusan,
        ]);

        return redirect('/matakuliah')->with('success', 'Data mahasiswa berhasil diperbarui!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $matakuliah = Matakuliah::where('id_matakuliah', $id)->firstOrFail();
        $matakuliah->delete();
        return redirect('/matakuliah')->with('success', 'Data mahasiswa berhasil dihapus!');

    }
}
