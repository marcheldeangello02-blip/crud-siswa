
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm mx-auto" style="max-width: 750px">
        <div class="card-header fw-bold">Detail Data Siswa</div>

        <div class="card-body">
            <p><strong>NISN:</strong> {{ $siswa->nisn }}</p>
            <p><strong>Nama:</strong> {{ $siswa->nama }}</p>
            <p><strong>Jenis Kelamin:</strong> {{ $siswa->jenis_kelamin }}</p>
            <p><strong>Kelas:</strong> {{ $siswa->kelas }}</p>
            <p><strong>Alamat:</strong> {{ $siswa->alamat }}</p>

            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
