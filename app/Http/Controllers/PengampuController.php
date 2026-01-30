<?php

namespace App\Http\Controllers;
use App\Models\Pengampu;
use App\Models\TahunAkademik;
use App\Models\Dosen;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class PengampuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengampu = Pengampu::with(['dosen', 'matakuliah', 'tahunAkademik'])
            ->latest()
            ->get();

        // Mengirim data ke view
        return view('pages.pengampu.show', compact('pengampu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Mengambil data untuk dropdown select
        $dosen = Dosen::all();
        $matakuliah = Matakuliah::all();
        $tahunAkademik = TahunAkademik::where('status', 'Aktif')->get();
        return view('pages.pengampu.add', compact('dosen', 'matakuliah', 'tahunAkademik'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_dosen' => 'required|exists:tb_dosen,id_dosen',
            'id_matakuliah' => 'required|exists:tb_matakuliah,id_matakuliah',
            'id_ta' => 'required|exists:tb_tahun_akademik,id_ta',
            'kelas' => 'required|string',
        ], [
            // Pesan error
            'id_dosen.required' => 'Dosen pengampu wajib dipilih',
            'id_dosen.exists' => 'Dosen yang dipilih tidak valid atau tidak terdaftar',
            'id_matakuliah.required' => 'Mata kuliah wajib dipilih',
            'id_matakuliah.exists' => 'Mata kuliah tidak ditemukan dalam sistem',
            'id_ta.required' => 'Tahun akademik wajib diisi',
            'id_ta.exists' => 'Tahun akadmeik tidak valid',
            'kelas.required' => 'Nama kelas tidak boleh kosong',
            'kelas.string' => 'Format nama kelas harus berupa teks',
        ]);

        // Simpan ke database
        Pengampu::create([
            'id_dosen' => $request->id_dosen,
            'id_matakuliah' => $request->id_matakuliah,
            'id_ta' => $request->id_ta,
            'kelas' => $request->kelas,
        ]);

        // Redirect kembali ke halaman daftar dengan pesan sukses
        return redirect('/pengampu')->with('success', 'Data pengampu berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Cari data berdasarkan ID
        $pengampu = Pengampu::findOrFail($id);
        $dosen = Dosen::all();
        $matakuliah = Matakuliah::all();
        $tahunAkademik = TahunAkademik::all();

        // Arahkan ke view edit (asumsi nama file: edit.blade.php)
        return view('pages.pengampu.edit', compact('pengampu', 'dosen', 'matakuliah', 'tahunAkademik'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Cari data berdasarkan ID
        $pengampu = Pengampu::findOrFail($id);
        $dosen = Dosen::all();
        $matakuliah = Matakuliah::all();
        $tahunAkademik = TahunAkademik::all();

        // Arahkan ke view edit
        return view('pages.pengampu.edit', compact('pengampu', 'dosen', 'matakuliah', 'tahunAkademik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_dosen' => 'required|exists:tb_dosen,id_dosen',
            'id_matakuliah' => 'required|exists:tb_matakuliah,id_matakuliah',
            'id_ta' => 'required|exists:tb_tahun_akademik,id_ta',
            'kelas' => 'required|string',
        ], [
            // Pesan error
            'id_dosen.required' => 'Dosen pengampu wajib dipilih',
            'id_dosen.exists' => 'Dosen yang dipilih tidak valid atau tidak terdaftar',
            'id_matakuliah.required' => 'Mata kuliah wajib dipilih',
            'id_matakuliah.exists' => 'Mata kuliah tidak ditemukan dalam sistem',
            'id_ta.required' => 'Tahun akademik wajib diisi',
            'id_ta.exists' => 'Tahun akademik tidak valid',
            'kelas.required' => 'Nama kelas tidak boleh kosong',
            'kelas.string' => 'Format nama kelas harus berupa teks',
        ]);

        // Cari dan update data
        $pengampu = Pengampu::findOrFail($id);
        $pengampu->update([
            'id_dosen' => $request->id_dosen,
            'id_matakuliah' => $request->id_matakuliah,
            'id_ta' => $request->id_ta,
            'kelas' => $request->kelas,
        ]);

        // Redirect dengan pesan sukses
        return redirect('/pengampu')->with('success', 'Data pengampu berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pengampu = Pengampu::where('id_pengampu', $id)->firstOrFail();
        $pengampu->delete();
        return redirect('/pengampu')->with('success', 'Data mahasiswa berhasil dihapus');
    }
}
