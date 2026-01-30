@extends('layouts.master')

@section('title', 'Daftar Nilai Siswa')

@section('konten')
    <a href="/matakuliah/create" class="btn btn-sm btn-primary mb-3">+ Tambah</a>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Daftar Nilai Siswa
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">NIM</th>
                            <th scope="col">Nama Mahasiswa</th>
                            <th scope="col">Mata Kuliah</th>
                            <th scope="col">Dosen</th>
                            <th class="text-center">Tugas</th>
                            <th class="text-center">UTS</th>
                            <th class="text-center">UAS</th>
                            <th class="text-center">Nilai Akhir</th>
                            <th class="text-center">Grade</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($nilai as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($nilai->currentPage() - 1) * $nilai->perPage() }}</td>
                                <td>{{ $item->mahasiswa->nim }}</td>
                                <td>{{ $item->mahasiswa->nama_mhs }}</td>
                                <td>{{ $item->matakuliah->nama_mk }} <br><small
                                        class="text-muted">({{ $item->matakuliah->kode_mk }})</small></td>
                                <td>{{ $item->dosen->nama_dosen }}</td>
                                <td class="text-center">{{ $item->nilai_tugas }}</td>
                                <td class="text-center">{{ $item->nilai_uts }}</td>
                                <td class="text-center">{{ $item->nilai_uas }}</td>
                                <td class="text-center">
                                    <strong class="text-primary">{{ $item->nilai_akhir }}</strong>
                                </td>
                                <td class="text-center">
                                    <span
                                        class="badge {{ $item->grade == 'A' || $item->grade == 'B' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $item->grade }}
                                    </span>
                                </td>
                                <td>
                                    <a href="/matakuliah/{{ $item->id_matakuliah }}/edit" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus{{ $item->id_matakuliah }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="hapus{{ $item->id_nilai }}" tabindex="-1"
                                aria-labelledby="modalLabel{{ $item->id_nilai }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalLabel{{ $item->id_nilai }}">Konfirmasi
                                                Hapus
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Apakah Anda yakin ingin menghapus data
                                            <strong>{{ $item->nama_mk }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>

                                            <form action="{{ route('nilai.destroy', $item->id_nilai) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Ya, Hapus! </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Data Kosong</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
