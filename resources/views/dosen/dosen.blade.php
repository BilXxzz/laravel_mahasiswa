@extends('layouts.main')

@section('title', 'Data Dosen')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Daftar Dosen Jurusan TI</h1>
        <p class="text-muted mb-0">Kelola dan lihat daftar dosen pengajar aktif beserta bidang program studi.</p>
    </div>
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
                <th width="180">NIDN</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Program Studi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($dosens as $d)
            <tr>
                <td class="text-center fw-semibold text-muted">{{ ($dosens->currentPage()-1)*$dosens->perPage()+$loop->iteration }}</td>
                <td><span class="badge bg-success bg-opacity-10 text-success fw-bold font-monospace px-3 py-2 rounded-pill">{{ $d->nidn }}</span></td>
                <td class="fw-semibold text-dark">{{ $d->nama_lengkap }}</td>
                <td><a href="mailto:{{ $d->email }}" class="text-mint-green"><i class="bi bi-envelope me-1"></i>{{ $d->email }}</a></td>
                <td><span class="badge bg-secondary bg-opacity-10 text-secondary fw-semibold px-3 py-2 rounded-pill"><i class="bi bi-journal-bookmark me-1"></i>{{ $d->prodi }}</span></td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center py-5">
                    <i class="bi bi-inbox text-muted display-4 mb-3 d-block"></i>
                    <p class="text-muted mb-0 fw-semibold">Belum ada data dosen.</p>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $dosens->links() }}
</div>
@endsection