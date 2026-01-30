<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::with('jurusan')->get();
        return view('pages.mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusan = Jurusan::all();
        return view('pages.mahasiswa.add', compact('jurusan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        // Validasi input
        // Nama tabel diubah menjadi 'tb_mahasiswa' pada aturan unique
        $request->validate([
            'nim' => 'required|unique:tb_mahasiswa,nim|max:20',
            'nama_mhs' => 'required|string|max:100',
            'tgl_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'no_tlp' => 'required|numeric',
            'alamat' => 'required|string',
            'angkatan' => 'required|digits:4',
            'status_mhs' => 'required|in:Aktif,Cuti,Lulus,Drop Out',
            'id_jurusan' => 'required|exists:tb_jurusan,id_jurusan' // Tambahkan exists untuk keamanan
        ], [
            // Pesan Error Custom
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar di sistem.',
            'nim.max' => 'NIM maksimal 20 karakter.',
            'nama_mhs.required' => 'Nama mahasiswa tidak boleh kosong.',
            'tgl_lahir.required' => 'Tanggal lahir harus diisi.',
            'tgl_lahir.date' => 'Format tanggal lahir tidak valid.',
            'jenis_kelamin.required' => 'Silakan pilih jenis kelamin.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki (L) atau Perempuan (P).',
            'no_tlp.required' => 'Nomor telepon wajib diisi.',
            'no_tlp.numeric' => 'Nomor telepon harus berupa angka.',
            'alamat.required' => 'Alamat lengkap harus diisi.',
            'angkatan.required' => 'Isi dengan 4 angka',
            'status_mhs.required' => 'Pilih salah satu',
            'id_jurusan.required' => 'Silakan pilih jurusan.',
            'id_jurusan.exists' => 'Jurusan yang dipilih tidak valid.'
        ]);

        // Simpan ke database
        Mahasiswa::create([
            'nim' => $request->nim,
            'nama_mhs' => $request->nama_mhs,
            'tgl_lahir' => $request->tgl_lahir,
            'jenis_kelamin' => $request->jenis_kelamin, // Tambahkan ini
            'no_tlp' => $request->no_tlp,
            'alamat' => $request->alamat,
            'angkatan' => $request->angkatan,
            'status_mhs' => $request->status_mhs,
            'id_jurusan' => $request->id_jurusan,    // Tambahkan ini agar relasi tersambung
        ]);

        // Redirect kembali ke halaman daftar dengan pesan sukses
        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan!');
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
        // Cari data mahasiswa berdasarkan ID
        $mahasiswa = Mahasiswa::findOrFail($id);
        $jurusan = Jurusan::all();

        // Arahkan ke view edit (asumsi nama file: edit.blade.php)
        return view('pages.mahasiswa.edit', compact('mahasiswa', 'jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. Validasi data
        $request->validate([
            // Parameter unique: tabel, kolom, id yang dikecualikan, kolom primary key
            'nim' => 'required|max:20|unique:tb_mahasiswa,nim,' . $id . ',id_mhs',
            'nama_mhs' => 'required|string|max:100',
            'tgl_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'no_tlp' => 'required|numeric',
            'alamat' => 'required|string',
            'angkatan' => 'required|digits:4',
            'status_mhs' => 'required|in:Aktif,Cuti,Lulus,Drop Out',
            'id_jurusan' => 'required|exists:tb_jurusan,id_jurusan',
        ], [
            'nim.unique' => 'NIM sudah digunakan oleh mahasiswa lain.',
            'no_tlp.numeric' => 'Nomor telepon harus berupa angka.',
            'jenis_kelamin.required' => 'Silakan pilih jenis kelamin.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki (L) atau Perempuan (P).',
            'id_jurusan.required' => 'Silakan pilih jurusan.',
            'id_jurusan.exists' => 'Jurusan yang dipilih tidak valid.',
        ]);

        // 2. Cari data mahasiswa
        $mahasiswa = Mahasiswa::where('id_mhs', $id)->firstOrFail();

        // 3. Update data ke database
        $mahasiswa->update([
            'nim' => $request->nim,
            'nama_mhs' => $request->nama_mhs,
            'tgl_lahir' => $request->tgl_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_tlp' => $request->no_tlp,
            'alamat' => $request->alamat,
            'angkatan' => $request->angkatan,
            'status_mhs' => $request->status_mhs,
            'id_jurusan' => $request->id_jurusan,
        ]);

        // 4. Redirect dengan pesan sukses
        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui!');

    }

    /**
     * Remove the specified resource from storage. 
     */
    public function destroy(string $id)
    {
        // 1. Cari data berdasarkan ID (menggunakan id_mhs)
        // firstOrFail akan otomatis melempar error 404 jika data tidak ditemukan
        $mahasiswa = Mahasiswa::where('id_mhs', $id)->firstOrFail();

        // 2. Hapus data dari database
        $mahasiswa->delete();

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus!');

    }

    public function indexDashboard()
    {
        // 1. Hitung total semua mahasiswa
        $totalMahasiswa = Mahasiswa::count();

        // 2. Ambil data 5 kota terbanyak untuk grafik
        $grafikKota = Mahasiswa::select('tempat_lahir', DB::raw('count(*) as total'))
            ->groupBy('tempat_lahir')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();

        // 3. Kirim data ke view dashboard
        return view('dashboard', compact('totalMahasiswa', 'grafikKota'));
    }
}
