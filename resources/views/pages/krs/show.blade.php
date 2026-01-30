@extends('layouts.master')
@section('title', 'Data KRS')

@section('konten')

    <a href="{{ route('krs.create') }}" class="btn btn-sm btn-primary mb-3">+ Tambah</a>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-file-signature me-1"></i>
                Data KRS (Kartu Rencana Studi)
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Mahasiswa</th>
                            <th scope="col">Mata Kuliah</th>
                            <th scope="col">Dosen</th>
                            <th scope="col" class="text-center">SKS</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($krs as $item)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>
                                    <strong>{{ $item->mahasiswa->nama_mhs ?? 'N/A' }}</strong><br>
                                    <small class="text-muted">{{ $item->mahasiswa->nim ?? '-' }}</small>
                                </td>
                                <td>{{ $item->pengampu->matakuliah->nama_mk ?? '-' }}</td>
                                <td>{{ $item->pengampu->dosen->nama_dosen ?? '-' }}</td>
                                <td class="text-center">{{ $item->pengampu->matakuliah->sks ?? '0' }}</td>
                                <td>
                                    @php
                                        $badge = [
                                            'Aktif' => 'bg-primary',
                                            'Drop' => 'bg-danger',
                                            'Withdraw' => 'bg-warning text-dark',
                                            'Selesai' => 'bg-success',
                                        ];
                                    @endphp
                                    <span class="badge {{ $badge[$item->status] ?? 'bg-secondary' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('krs.edit', $item->id_krs) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus{{ $item->id_krs }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            {{-- Modal Hapus --}}
                            <div class="modal fade" id="hapus{{ $item->id_krs }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Apakah Anda yakin ingin menghapus KRS mahasiswa
                                            <strong>{{ $item->mahasiswa->nama_mhs }}</strong>
                                            untuk mata kuliah
                                            <strong>{{ $item->pengampu->matakuliah->nama_mk }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('krs.destroy', $item->id_krs) }}" method="POST">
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
                                <td colspan="7" class="text-center">Data Kosong</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
