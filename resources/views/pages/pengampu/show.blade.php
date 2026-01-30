@extends('layouts.master')

@section('title', 'Data Pengampu')

@section('konten')
    <a href="/pengampu/create" class="btn btn-sm btn-primary mb-3">+ Tambah</a>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chalkboard-teacher me-1"></i>
                Data Plotting Pengampu Dosen
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Dosen Pengampu</th>
                            <th scope="col">Mata Kuliah</th>
                            <th scope="col">SKS</th>
                            <th scope="col">Tahun Akademik</th>
                            <th scope="col">Semester</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengampu as $item)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                {{-- Mengambil data dari relasi model Dosen --}}
                                <td>
                                    <strong>{{ $item->dosen->nama_dosen }}</strong><br>
                                    <small class="text-muted">NIDN: {{ $item->dosen->nidn }}</small>
                                </td>
                                {{-- Mengambil data dari relasi model Matakuliah --}}
                                <td>{{ $item->matakuliah->nama_mk }}</td>
                                <td class="text-center">{{ $item->matakuliah->sks }}</td>
                                {{-- Mengambil data dari relasi model TahunAkademik --}}
                                <td>{{ $item->tahunAkademik->tahun }}</td>
                                <td>
                                    <span
                                        class="badge {{ $item->tahunAkademik->semester == 'Ganjil' ? 'bg-info' : 'bg-success' }}">
                                        {{ $item->tahunAkademik->semester }}
                                    </span>
                                </td>
                                <td>{{ $item->kelas ?? '-' }}</td>
                                <td>
                                    <a href="/pengampu/{{ $item->id_pengampu }}/edit" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus{{ $item->id_pengampu }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            {{-- Modal Hapus --}}
                            <div class="modal fade" id="hapus{{ $item->id_pengampu }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Apakah Anda yakin ingin menghapus plotting dosen
                                            <strong>{{ $item->dosen->nama_dosen }}</strong>
                                            untuk mata kuliah <strong>{{ $item->matakuliah->nama_mk }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('pengampu.destroy', $item->id_pengampu) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Belum ada data plotting pengampu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
