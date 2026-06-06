@extends('layouts.app')

@section('title', 'Detail Proyek')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 style="font-weight: 600; color: #333;">Detail Proyek</h3>
        <a href="{{ route('proyek.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="table-card">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <h5 class="mb-0"><i class="fas fa-folder-open me-2"></i>{{ $proyek->name_proyek }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="p-3" style="background: #f8f9fa; border-radius: 10px;">
                        <small class="text-muted d-block mb-1">Jenis Proyek</small>
                        <strong><i class="fas fa-tag me-2"></i>{{ $proyek->jenis_proyek }}</strong>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="p-3" style="background: #f8f9fa; border-radius: 10px;">
                        <small class="text-muted d-block mb-1">Status</small>
                        <span class="badge bg-{{ 
                            $proyek->status_proyek == 'Selesai' ? 'success' : 
                            ($proyek->status_proyek == 'Proses' ? 'info' : 
                            ($proyek->status_proyek == 'Revisi' ? 'warning' : 'secondary')) 
                        }} px-3 py-2">
                            {{ $proyek->status_proyek }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="p-3" style="background: #f8f9fa; border-radius: 10px;">
                    <small class="text-muted d-block mb-1">Teknologi</small>
                    <strong><i class="fas fa-code me-2"></i>{{ $proyek->teknologi }}</strong>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="p-3" style="background: #f8f9fa; border-radius: 10px;">
                        <small class="text-muted d-block mb-1">Tanggal Mulai</small>
                        <strong><i class="fas fa-calendar-alt me-2"></i>{{ $proyek->tanggal_mulai->format('d M Y') }}</strong>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="p-3" style="background: #f8f9fa; border-radius: 10px;">
                        <small class="text-muted d-block mb-1">Tanggal Selesai</small>
                        <strong><i class="fas fa-calendar-check me-2"></i>{{ $proyek->tanggal_selesai ? $proyek->tanggal_selesai->format('d M Y') : 'Belum selesai' }}</strong>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="p-3" style="background: #f8f9fa; border-radius: 10px;">
                    <small class="text-muted d-block mb-1">Deskripsi</small>
                    <p class="mb-0">{{ $proyek->deskripsi }}</p>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white">
            <a href="{{ route('proyek.edit', $proyek->id) }}" class="btn btn-warning text-white">
                <i class="fas fa-edit"></i> Edit Proyek
            </a>
            <a href="{{ route('proyek.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection