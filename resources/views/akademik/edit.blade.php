@extends('layouts.main')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="row justify-content-center mb-5">
    <div class="col-md-8">
        <div class="card border-0">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square"></i> Edit Data Mahasiswa
                </h4>
            </div>
            <div class="card-body p-4 p-md-5">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <strong class="small">Terjadi kesalahan input:</strong>
                        </div>
                        <ul class="mb-0 small ps-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/mahasiswa/{{ $mhs->id }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nim') is-invalid @enderror" id="nim" name="nim" value="{{ old('nim', $mhs->nim) }}" placeholder="Contoh: 2201092055" required>
                            @error('nim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $mhs->nama_lengkap) }}" placeholder="Contoh: Budi Santoso" required>
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $mhs->tempat_lahir) }}" placeholder="Contoh: Padang" required>
                            @error('tempat_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tgl_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tgl_lahir') is-invalid @enderror" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir', $mhs->tgl_lahir) }}" required>
                            @error('tgl_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $mhs->email) }}" placeholder="Contoh: budi@gmail.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">No HP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ old('no_hp', $mhs->no_hp) }}" placeholder="Contoh: 08123456789" required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="prodi" class="form-label">Program Studi <span class="text-danger">*</span></label>
                            <select class="form-select @error('prodi') is-invalid @enderror" id="prodi" name="prodi" required>
                                <option value="">-- Pilih Program Studi --</option>
                                <option value="Teknik Informatika" {{ old('prodi', $mhs->prodi) == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                                <option value="Sistem Informasi" {{ old('prodi', $mhs->prodi) == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                                <option value="Teknik Elektro" {{ old('prodi', $mhs->prodi) == 'Teknik Elektro' ? 'selected' : '' }}>Teknik Elektro</option>
                            </select>
                            @error('prodi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="ipk" class="form-label">IPK <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" max="4.00" class="form-control @error('ipk') is-invalid @enderror" id="ipk" name="ipk" value="{{ old('ipk', $mhs->ipk) }}" placeholder="Rentang: 0.00 - 4.00" required>
                            @error('ipk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Tuliskan alamat lengkap mahasiswa disini...">{{ old('alamat', $mhs->alamat) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="/mahasiswa" class="btn btn-secondary shadow-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary shadow-sm">
                            <i class="bi bi-save"></i> Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
