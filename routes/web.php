<?php

use App\Http\Controllers\JurusanController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\TahunAkademikController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengampuController;
use App\Http\Controllers\KrsController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\Nilai;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\DB;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    $totalMahasiswa = Mahasiswa::count();
    $totalDosen = Dosen::count();
    $totalJurusan = Jurusan::count();

    // Query untuk grafik Jurusan
    $grafikJurusan = Mahasiswa::join('tb_jurusan', 'tb_mahasiswa.id_jurusan', '=', 'tb_jurusan.id_jurusan')
        ->select('tb_jurusan.nama_jurusan', DB::raw('count(*) as total'))
        ->groupBy('tb_jurusan.nama_jurusan')
        ->get();

    // Kirim grafikJurusan ke view
    return view('dashboard', compact('totalMahasiswa', 'totalDosen', 'totalJurusan', 'grafikJurusan'));
});
// Route::get('/', function () {
//     return view('dashboard');
// });

Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('dosen', DosenController::class);
Route::resource('fakultas', FakultasController::class);
Route::resource('jurusan', JurusanController::class);
Route::resource('matakuliah', MatakuliahController::class);
Route::resource('nilai', NilaiController::class);
Route::resource('tahun_akademik', TahunAkademikController::class);
Route::resource('pengampu', PengampuController::class);
Route::resource('krs', KrsController::class);



Route::get('dashboard', [DashboardController::class, 'index']);//read data menampilkan data
