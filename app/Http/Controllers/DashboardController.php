<?php

namespace App\Http\Controllers;
use App\Models\Jurusan;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\DB;


use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalDosen = Dosen::count();
        $totalJurusan = Jurusan::count();

        // Query untuk grafik: Menghitung mahasiswa per JURUSAN
        // Kita join ke tb_jurusan agar bisa mengambil NAMA JURUSAN-nya, bukan sekedar ID
        $grafikJurusan = Mahasiswa::join('tb_jurusan', 'tb_mahasiswa.id_jurusan', '=', 'tb_jurusan.id_jurusan')
            ->select('tb_jurusan.nama_jurusan', DB::raw('count(*) as total'))
            ->groupBy('tb_jurusan.nama_jurusan')
            ->get();

        return view('dashboard', compact('totalMahasiswa', 'totalDosen', 'totalJurusan', 'grafikJurusan'));
    }
}
