@extends('layouts.master')

@section('title', 'Dashboard Utama')

@section('konten')
    <div class="container-fluid px-4">
        <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-3">
            {{-- <h1 class="h3 mb-0 text-gray-800">Dashboard</h1> --}}
            {{-- <button class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
            </button> --}}
        </div>

        {{-- Alert --}}
        <div class="alert alert-primary alert-dismissible fade show shadow mb-4" role="alert">
            <strong>Selamat Datang!</strong> Anda login sebagai Admin Aplikasi SIMA.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        {{-- Statistik Cards --}}
        <div class="row">
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Mahasiswa</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMahasiswa }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Dosen</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalDosen ?? 0 }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Jurusan</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalJurusan ?? 0 }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-university fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Grafik Section --}}
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Sebaran Asal Kota Mahasiswa</h6>
                        <i class="fas fa-chart-bar text-gray-400"></i>
                    </div>
                    <div class="card-body">
                        <div class="chart-area" style="position: relative; height:40vh;">
                            <canvas id="myBarChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('myBarChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                // Mengambil label Nama Jurusan
                labels: {!! json_encode($grafikJurusan->pluck('nama_jurusan')) !!},
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: {!! json_encode($grafikJurusan->pluck('total')) !!},
                    backgroundColor: 'rgba(78, 115, 223, 0.5)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1 // Agar angka di sumbu Y bulat (1, 2, 3...)
                        }
                    }
                }
            }
        });
    </script>
@endsection
