@extends('layouts.main')

@section('title', 'Data Prodi')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Daftar Program Studi</h1>
        <p class="text-muted mb-0">Lihat seluruh daftar program studi aktif beserta Kepala Program Studi (Kaprodi) masing-masing.</p>
    </div>
</div>

<div class="table-responsive-custom">
    <table class="table table-striped table-hover mb-0">
        <thead>
            <tr>
                <th width="80" class="text-center">No</th>
                <th width="150">Kode Prodi</th>
                <th>Nama Program Studi</th>
                <th>Kepala Program Studi (Kaprodi)</th>
            </tr>
        </thead>

        <tbody>
        @forelse($prodis as $p)
            <tr>
                <td class="text-center fw-semibold text-muted">{{ ($prodis->currentPage()-1)*$prodis->perPage()+$loop->iteration }}</td>
                <td><span class="badge bg-success bg-opacity-10 text-success fw-bold font-monospace px-3 py-2 rounded-pill">{{ $p->kode_prodi }}</span></td>
                <td class="fw-semibold text-dark">{{ $p->nama_prodi }}</td>
                <td><span class="fw-medium text-dark"><i class="bi bi-person-circle me-2 text-success"></i>{{ $p->kaprodi }}</span></td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center py-5">
                    <i class="bi bi-inbox text-muted display-4 mb-3 d-block"></i>
                    <p class="text-muted mb-0 fw-semibold">Belum ada data program studi.</p>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $prodis->links() }}
</div>
@endsection