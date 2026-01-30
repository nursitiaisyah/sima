<?php

namespace App\Http\Controllers;
use App\Models\Jurusan;
use App\Models\Dosen;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dosen = Dosen::with('jurusan')->get();
        return view('pages.dosen.show', compact('dosen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusan = Jurusan::all();
        return view('pages.dosen.add', compact('jurusan'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // unique:nama_tabel,nama_kolom
            'nidn' => 'required|unique:tb_dosen,nidn',
            'nama_dosen' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'no_tlp' => 'required|numeric',
            'email' => 'required|email',
            'id_jurusan' => 'required|exists:tb_jurusan,id_jurusan'
        ], [
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.unique' => 'NIDN ini sudah terdaftar di sistem.', // Pesan untuk error tadi
            'nama_dosen.required' => 'Nama dosen tidak boleh kosong.',
            'jenis_kelamin.required' => 'Silahkan pilih jenis kelamin.',
            'no_tlp.numeric' => 'Nomor telepon harus berupa angka.',
            'email.email' => 'Format email salah.',
            'id_jurusan.exists' => 'Jurusan tidak valid.'
        ]);
        Dosen::create([
            'nidn' => $request->nidn,
            'nama_dosen' => $request->nama_dosen,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_tlp' => $request->no_tlp,
            'email' => $request->email,
            'id_jurusan' => $request->id_jurusan,
        ]);

        return redirect('/dosen')->with('success', 'Data dosen berhasil ditambahkan!');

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
        $dosen = Dosen::findOrFail($id);
        $jurusan = Jurusan::all();

        return view('pages.dosen.edit', compact('dosen', 'jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            // 'unique:tabel,kolom,id_yang_dikecualikan,primary_key'
            'nidn' => 'required|unique:tb_dosen,nidn,' . $id . ',id_dosen',
            'nama_dosen' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'no_tlp' => 'required|numeric',
            'email' => 'required|email',
            'id_jurusan' => 'required|exists:tb_jurusan,id_jurusan'
        ], [
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.unique' => 'NIDN ini sudah digunakan oleh dosen lain.',
            'nama_dosen.required' => 'Nama dosen tidak boleh kosong.',
            'jenis_kelamin.required' => 'Silahkan pilih jenis kelamin.',
            'no_tlp.required' => 'Nomor telepon wajib diisi.',
            'no_tlp.numeric' => 'Nomor telepon harus berupa angka.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'id_jurusan.required' => 'Silahkan pilih jurusan.',
            'id_jurusan.exists' => 'Jurusan tidak valid.'
        ]);
        // Cari data dosen berdasarkan ID
        $dosen = Dosen::findOrFail($id);

        // Update data
        $dosen->update([
            'nidn' => $request->nidn,
            'nama_dosen' => $request->nama_dosen,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_tlp' => $request->no_tlp,
            'email' => $request->email,
            'id_jurusan' => $request->id_jurusan,
        ]);

        return redirect('/dosen')->with('success', 'Data dosen berhasil diperbarui!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dosen = Dosen::where('id_dosen', $id)->firstOrFail();
        $dosen->delete();
        return redirect('/dosen')->with('success', 'Data dosen berhasil dihapus!');

    }
}
