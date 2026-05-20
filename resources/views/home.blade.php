@extends('layouts.main')

@section('title', 'Home - Akademik')

@section('content')
<div class="hero-section text-center text-md-start">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="display-4 fw-extrabold mb-3">Selamat Datang di SIAK PNP</h1>
            <p class="fs-5 mb-4 opacity-90">Sistem Informasi Akademik modern untuk mengelola seluruh data mahasiswa, dosen pengajar, dan program studi secara terintegrasi, cepat, dan mudah.</p>
            <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-md-start">
                <a href="/mahasiswa" class="btn btn-primary btn-lg"><i class="bi bi-people-fill"></i> Data Mahasiswa</a>
                <a href="/dosen" class="btn btn-outline-light btn-lg"><i class="bi bi-person-badge"></i> Data Dosen</a>
            </div>
        </div>
        <div class="col-md-4 d-none d-md-block text-center">
            <i class="bi bi-mortarboard" style="font-size: 8rem; color: rgba(255, 255, 255, 0.15);"></i>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-3">
                    <div class="p-3 rounded-circle bg-success bg-opacity-10 text-success me-3">
                        <i class="bi bi-people-fill fs-3 text-success"></i>
                    </div>
                    <h4 class="mb-0 card-title">Mahasiswa</h4>
                </div>
                <p class="text-muted flex-grow-1">Kelola data seluruh mahasiswa aktif, tambahkan data mahasiswa baru, atau ubah profil akademik mahasiswa secara efisien.</p>
                <a href="/mahasiswa-create" class="btn btn-primary w-100 justify-content-center"><i class="bi bi-plus-circle"></i> Tambah Mahasiswa</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-3">
                    <div class="p-3 rounded-circle bg-success bg-opacity-10 text-success me-3">
                        <i class="bi bi-person-badge-fill fs-3 text-success"></i>
                    </div>
                    <h4 class="mb-0 card-title">Dosen</h4>
                </div>
                <p class="text-muted flex-grow-1">Kelola data dosen pengajar Jurusan Teknik Informatika beserta dengan rincian kontak dan profil program studinya.</p>
                <a href="/dosen" class="btn btn-outline-secondary w-100 justify-content-center"><i class="bi bi-search"></i> Lihat Data Dosen</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-3">
                    <div class="p-3 rounded-circle bg-success bg-opacity-10 text-success me-3">
                        <i class="bi bi-book-fill fs-3 text-success"></i>
                    </div>
                    <h4 class="mb-0 card-title">Program Studi</h4>
                </div>
                <p class="text-muted flex-grow-1">Lihat dan analisis daftar Program Studi beserta dengan Kepala Program Studi (Kaprodi) masing-masing bidang keilmuan.</p>
                <a href="/prodi" class="btn btn-outline-secondary w-100 justify-content-center"><i class="bi bi-arrow-right-circle"></i> Buka Portal Prodi</a>
            </div>
        </div>
    </div>
</div>
@endsection