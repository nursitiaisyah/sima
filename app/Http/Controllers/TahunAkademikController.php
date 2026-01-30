<?php

namespace App\Http\Controllers;
use App\Models\TahunAkademik;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class TahunAkademikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahunAkademik = TahunAkademik::all();
        return view('pages.tahun_akademik.show', compact('tahunAkademik'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.tahun_akademik.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi input sesuai dengan struktur database
        $request->validate([
            'tahun' => 'required|string|max:9', // Contoh: 2025/2026
            'semester' => 'required|in:Ganjil,Genap',
            'status' => 'required|in:Aktif,Nonaktif,Tutup',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
        ], [
            // Pesan Error Custom
            'tahun.required' => 'Tahun akademik wajib diisi.',
            'semester.required' => 'Pilih salah satu semester.',
            'semester.in' => 'Format semester tidak valid.',
            'status.required' => 'Status harus dipilih.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
        ]);

        // 2. Simpan ke database
        TahunAkademik::create([
            'tahun' => $request->tahun,
            'semester' => $request->semester,
            'status' => $request->status,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);
        return redirect('/tahun_akademik')->with('success', 'Data tahun akademik berhasil ditambahkan!');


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
        //
        $tahunAkademik = TahunAkademik::findOrFail($id);
        return view('pages.tahun_akademik.edit', compact('tahunAkademik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tahun' => 'required|string|max:9', // Contoh: 2025/2026
            'semester' => 'required|in:Ganjil,Genap',
            'status' => 'required|in:Aktif,Nonaktif,Tutup',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
        ], [
            'tahun.required' => 'Tahun akademik wajib diisi.',
            'semester.required' => 'Pilih salah satu semester.',
            'semester.in' => 'Format semester tidak valid.',
            'status.required' => 'Status harus dipilih.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
        ]);
        $tahunAkedemik = TahunAkademik::where('id_ta', $id)->firstOrFail();
        $tahunAkedemik->update([
            'tahun' => $request->tahun,
            'semester' => $request->semester,
            'status' => $request->status,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai
        ]);
        return redirect('/tahun_akademik')->with('success', 'Data tahun akademik berhasil diperbarui !');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tahunAkademik = TahunAkademik::where('id_ta', $id)->firstOrFail();
        $tahunAkademik->delete();
        return redirect('/tahun_akademik')->with('success', 'Data tahun akademik bershasil dihapus!');
    }
}
