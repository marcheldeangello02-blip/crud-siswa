
@extends('layouts.app')

@section('content')
<div class="container py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>Periksa kembali data yang dimasukkan.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary bg-gradient text-white p-3 rounded-top-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-people-fill me-2"></i>Data Siswa SMK Fatahillah Cileungsi
            </h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('siswa.export.pdf') }}" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm fw-semibold">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                </a>
                <a href="{{ route('siswa.export.excel') }}" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm fw-semibold">
                    <i class="bi bi-file-earmark-excel me-1"></i>Excel
                </a>
                <a href="{{ route('siswa.create') }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Siswa
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center px-3" style="width: 5%">No</th>
                            <th class="text-center">Foto</th>
                            <th>NISN</th>
                            <th>Nama Lengkap</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th class="text-center" style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($siswas as $key => $siswa)
                            <tr>
                                <td class="text-center fw-medium text-muted">{{ $siswas->firstItem() + $key }}</td>
                                <td class="text-center">
                                    @if ($siswa->foto)
                                        <img src="{{ asset('storage/' . $siswa->foto) }}" class="rounded-circle shadow-sm" style="width: 48px; height: 48px; object-fit: cover;" alt="Foto {{ $siswa->nama }}">
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                            <i class="bi bi-person-fill fs-5"></i>
                                        </span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $siswa->nisn }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">
                                        {{ $siswa->kelas }}
                                    </span>
                                </td>
                                <td>
                                    @if ($siswa->jenis_kelamin === 'L')
                                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3">
                                            <i class="bi bi-gender-male me-1"></i>Laki-laki
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle rounded-pill px-3">
                                            <i class="bi bi-gender-female me-1"></i>Perempuan
                                        </span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ $siswa->alamat }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Aksi data siswa">
                                        <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-outline-warning" title="Edit data">
                                            <i class="bi bi-pencil-square"></i>
                                            <span class="visually-hidden">Edit</span>
                                        </a>
                                        <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus data">
                                                <i class="bi bi-trash"></i>
                                                <span class="visually-hidden">Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                    Belum ada data siswa yang tersimpan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($siswas->hasPages())
            <div class="card-footer bg-white border-0 px-3 py-3">
                {{ $siswas->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
