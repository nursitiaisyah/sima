@extends('layouts.master')

@section('title', 'Data Mahasiswa')

@section('konten')
    <a href="/mahasiswa/create" class="btn btn-sm btn-primary mb-3">+ Tambah</a>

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
                Data Mahasiswa
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">NIM</th>
                            <th scope="col">Nama Mhs</th>
                            <th scope="col">Tanggal Lahir</th>
                            <th scope="col">JK</th>
                            <th scope="col">No Tlp</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">Angkatan</th>
                            <th scope="col">Status</th>
                            <th scope="col">Jurusan</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswa as $item)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $item->nim }}</td>
                                <td>{{ $item->nama_mhs }}</td>
                                <td>{{ $item->tgl_lahir }}</td>
                                <td>{{ $item->jenis_kelamin }}</td>
                                <td>{{ $item->no_tlp }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>{{ $item->angkatan }}</td>
                                <td>{{ $item->status_mhs }}</td>
                                {{-- Gunakan relasi agar muncul NAMA, bukan ID --}}
                                <td>{{ $item->jurusan->nama_jurusan ?? 'Belum Diatur' }}</td>
                                <td>
                                    <a href="/mahasiswa/{{ $item->id_mhs }}/edit" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus{{ $item->id_mhs }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="hapus{{ $item->id_mhs }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Apakah Anda yakin ingin menghapus jurusan
                                            <strong>{{ $item->nama_mhs }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('mahasiswa.destroy', $item->id_mhs) }}" method="POST">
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
                                {{-- Colspan harus 6 sesuai jumlah kolom TH di atas --}}
                                <td colspan="6" class="text-center">Data Kosong</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
