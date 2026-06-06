@extends('layouts.app')

@section('title', 'Edit Proyek')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 style="font-weight: 600; color: #333;">Edit Proyek</h3>
        <a href="{{ route('proyek.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="table-card">
        <div class="card-header">
            <h5><i class="fas fa-edit me-2"></i>Form Edit Proyek</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('proyek.update', $proyek->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Proyek <span class="text-danger">*</span></label>
                    <input type="text" name="name_proyek" class="form-control @error('name_proyek') is-invalid @enderror" value="{{ old('name_proyek', $proyek->name_proyek) }}" required>
                    @error('name_proyek')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jenis Proyek <span class="text-danger">*</span></label>
                        <select name="jenis_proyek" class="form-select @error('jenis_proyek') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Web" {{ old('jenis_proyek', $proyek->jenis_proyek) == 'Web' ? 'selected' : '' }}>Web</option>
                            <option value="Mobile" {{ old('jenis_proyek', $proyek->jenis_proyek) == 'Mobile' ? 'selected' : '' }}>Mobile</option>
                            <option value="Desktop" {{ old('jenis_proyek', $proyek->jenis_proyek) == 'Desktop' ? 'selected' : '' }}>Desktop</option>
                            <option value="UI Design" {{ old('jenis_proyek', $proyek->jenis_proyek) == 'UI Design' ? 'selected' : '' }}>UI Design</option>
                        </select>
                        @error('jenis_proyek')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Teknologi <span class="text-danger">*</span></label>
                        <input type="text" name="teknologi" class="form-control @error('teknologi') is-invalid @enderror" value="{{ old('teknologi', $proyek->teknologi) }}" required>
                        @error('teknologi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4" required>{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Status Proyek <span class="text-danger">*</span></label>
                    <select name="status_proyek" class="form-select @error('status_proyek') is-invalid @enderror" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Perencanaan" {{ old('status_proyek', $proyek->status_proyek) == 'Perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                        <option value="Proses" {{ old('status_proyek', $proyek->status_proyek) == 'Proses' ? 'selected' : '' }}>Proses</option>
                        <option value="Revisi" {{ old('status_proyek', $proyek->status_proyek) == 'Revisi' ? 'selected' : '' }}>Revisi</option>
                        <option value="Selesai" {{ old('status_proyek', $proyek->status_proyek) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status_proyek')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai', $proyek->tanggal_mulai->format('Y-m-d')) }}" required>
                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{ old('tanggal_selesai', $proyek->tanggal_selesai ? $proyek->tanggal_selesai->format('Y-m-d') : '') }}">
                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('proyek.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection