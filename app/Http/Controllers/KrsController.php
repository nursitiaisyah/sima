<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Pengampu;

class KrsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Nama relasi harus sama dengan nama fungsi di Model (mahasiswa)
        $krs = Krs::with(['mahasiswa', 'pengampu.matakuliah', 'pengampu.dosen'])->get();
        return view('pages.krs.show', compact('krs'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mengambil semua data mahasiswa
        $mahasiswa = Mahasiswa::all();

        // Mengambil data pengampu beserta data matakuliah dan dosennya sekaligus
        $pengampu = Pengampu::with(['matakuliah', 'dosen'])->get();

        // Pastikan path view sesuai dengan folder kamu (tadi kamu tulis pages.krs.add)
        return view('pages.krs.add', compact('mahasiswa', 'pengampu'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'id_mhs' => 'required|exists:tb_mahasiswa,id_mhs',
            'id_pengampu' => 'required|exists:tb_pengampu,id_pengampu',
            'status' => 'required|in:Aktif,Drop,Withdraw,Selesai',
        ], [
            'id_mhs.required' => 'Mahasiswa harus dipilih.',
            'id_pengampu.required' => 'Mata kuliah harus dipilih.',
            'id_mhs.exists' => 'Data mahasiswa tidak valid.',
        ]);

        // 2. Simpan Data ke Database
        // Pastikan model Krs sudah memiliki $fillable = ['id_mhs', 'id_pengampu', 'status']
        Krs::create([
            'id_mhs' => $request->id_mhs,
            'id_pengampu' => $request->id_pengampu,
            'status' => $request->status,
        ]);

        // 3. Redirect kembali dengan pesan sukses
        return redirect('/krs')->with('success', 'Data mahasiswa berhasil ditambahkan!');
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
        // 1. Cari data KRS berdasarkan ID
        // Gunakan findOrFail agar jika ID tidak ditemukan, otomatis muncul error 404
        $krs = Krs::findOrFail($id);

        // 2. Ambil data pendukung untuk dropdown (sama seperti di create)
        $mahasiswa = Mahasiswa::all();
        $pengampu = Pengampu::with(['matakuliah', 'dosen'])->get();

        // 3. Kirim semua data ke view 'pages.krs.edit' (atau sesuaikan folder kamu)
        return view('pages.krs.edit', compact('krs', 'mahasiswa', 'pengampu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. Validasi Input
        $request->validate([
            'id_mhs' => 'required|exists:tb_mahasiswa,id_mhs',
            'id_pengampu' => 'required|exists:tb_pengampu,id_pengampu',
            'status' => 'required|in:Aktif,Drop,Withdraw,Selesai',
        ], [
            'id_mhs.required' => 'Mahasiswa tidak boleh kosong.',
            'id_pengampu.required' => 'Mata kuliah tidak boleh kosong.',
        ]);

        // 2. Cari data yang akan diupdate
        $krs = Krs::findOrFail($id);

        // 3. Eksekusi Perubahan
        $krs->update([
            'id_mhs' => $request->id_mhs,
            'id_pengampu' => $request->id_pengampu,
            'status' => $request->status,
        ]);

        // 4. Kembali ke index dengan pesan sukses
        return redirect('/krs')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $krs = Krs::where('id_krs', $id)->firstOrFail();

        $krs->delete();
        return redirect('/krs')->with('success', 'Dara KRS berhasil dihapus!');
    }
}
