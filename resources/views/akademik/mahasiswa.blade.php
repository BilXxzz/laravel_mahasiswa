@extends('layouts.main')

@section('title', 'Data Mahasiswa')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Daftar Mahasiswa Jurusan TI</h1>
        <p class="text-muted mb-0">Kelola informasi mahasiswa, IPK, dan data alamat akademik secara terpusat.</p>
    </div>
    <a href="/mahasiswa-create" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Tambah Mahasiswa
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="table-responsive-custom">
    <table class="table table-striped table-hover mb-0">
        <thead>
            <tr>
                <th width="80" class="text-center">No</th>
                <th width="150">NIM</th>
                <th>Nama Lengkap</th>
                <th width="120" class="text-center">IPK</th>
                <th>Alamat</th>
                <th width="120" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswas as $mahasiswa)
            <tr>
                <td class="text-center fw-semibold text-muted">{{ ($mahasiswas->currentPage()-1)*$mahasiswas->perPage()+$loop->iteration }}</td>
                <td><span class="badge bg-success bg-opacity-10 text-success fw-bold font-monospace px-3 py-2 rounded-pill">{{ $mahasiswa->nim }}</span></td>
                <td class="fw-semibold text-dark">{{ $mahasiswa->nama_lengkap }}</td> 
                <td class="text-center">
                    @if($mahasiswa->ipk >= 3.5)
                        <span class="badge bg-success px-3 py-2 rounded-pill fw-bold"><i class="bi bi-star-fill me-1"></i> {{ number_format($mahasiswa->ipk, 2) }}</span>
                    @elseif($mahasiswa->ipk >= 3.0)
                        <span class="badge bg-info px-3 py-2 rounded-pill fw-bold text-white">{{ number_format($mahasiswa->ipk, 2) }}</span>
                    @else
                        <span class="badge bg-warning px-3 py-2 rounded-pill fw-bold text-white">{{ number_format($mahasiswa->ipk, 2) }}</span>
                    @endif
                </td>  
                <td class="text-muted"><i class="bi bi-geo-alt me-1"></i> {{ $mahasiswa->alamat ?? '-' }}</td>
                <td class="text-center">
                    <a href="/mahasiswa/{{ $mahasiswa->id }}/edit" class="btn btn-warning btn-sm shadow-sm" title="Edit Data">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5">
                    <i class="bi bi-inbox text-muted display-4 mb-3 d-block"></i>
                    <p class="text-muted mb-0 fw-semibold">Belum ada data mahasiswa.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $mahasiswas->links() }}
</div>
@endsection