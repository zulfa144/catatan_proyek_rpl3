@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4" style="font-weight: 600; color: #333;">Dashboard Overview</h3>
    
    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="stat-card card-primary">
                <div class="stat-label">Total Proyek</div>
                <div class="stat-value">{{ $totalProyek }}</div>
                <i class="fas fa-folder stat-icon"></i>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="stat-card card-warning">
                <div class="stat-label">Perencanaan</div>
                <div class="stat-value">{{ $proyekPerencanaan }}</div>
                <i class="fas fa-clock stat-icon"></i>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="stat-card card-info">
                <div class="stat-label">Proses</div>
                <div class="stat-value">{{ $proyekProses }}</div>
                <i class="fas fa-spinner stat-icon"></i>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="stat-card card-success">
                <div class="stat-label">Selesai</div>
                <div class="stat-value">{{ $proyekSelesai }}</div>
                <i class="fas fa-check-circle stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Proyek Terbaru -->
    <div class="table-card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0"><i class="fas fa-history me-2"></i>5 Proyek Terbaru</h5>
            <a href="{{ route('proyek.create') }}" class="btn btn-primary-custom text-white">
                <i class="fas fa-plus"></i> Tambah Proyek
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead style="background: #f8f9fa;">
                        <tr>
                            <th style="border: none;">No</th>
                            <th style="border: none;">Nama Proyek</th>
                            <th style="border: none;">Jenis</th>
                            <th style="border: none;">Status</th>
                            <th style="border: none;">Tanggal Mulai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proyekTerbaru as $index => $proyek)
                        <tr>
                            <td data-label="No">{{ $index + 1 }}</td>
                            <td data-label="Nama Proyek">
                                <strong>{{ $proyek->name_proyek }}</strong>
                            </td>
                            <td data-label="Jenis">
                                <span class="badge bg-light text-dark">
                                    {{ $proyek->jenis_proyek }}
                                </span>
                            </td>
                            <td data-label="Status">
                                <span class="badge bg-{{ 
                                    $proyek->status_proyek == 'Selesai' ? 'success' : 
                                    ($proyek->status_proyek == 'Proses' ? 'info' : 
                                    ($proyek->status_proyek == 'Revisi' ? 'warning' : 'secondary')) 
                                }} px-3 py-2">
                                    {{ $proyek->status_proyek }}
                                </span>
                            </td>
                            <td data-label="Tanggal Mulai">{{ $proyek->tanggal_mulai->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada proyek. Mulai tambahkan proyek pertamamu!</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection