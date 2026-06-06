@extends('layouts.app')

@section('title', 'Data Proyek')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 style="font-weight: 600; color: #333;">Data Proyek Saya</h3>
        <a href="{{ route('proyek.create') }}" class="btn btn-primary-custom text-white">
            <i class="fas fa-plus"></i> Tambah Proyek
        </a>
    </div>

    <div class="table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-folder me-2"></i>Daftar Proyek</h5>
            <span class="badge bg-primary px-3 py-2">{{ $proyeks->total() }} Proyek</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead style="background: #f8f9fa;">
                        <tr>
                            <th style="border: none;">No</th>
                            <th style="border: none;">Nama Proyek</th>
                            <th style="border: none;">Jenis</th>
                            <th style="border: none;">Teknologi</th>
                            <th style="border: none;">Status</th>
                            <th style="border: none;">Tanggal Mulai</th>
                            <th style="border: none; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proyeks as $index => $proyek)
                        <tr>
                            <td data-label="No">{{ $proyeks->firstItem() + $index }}</td>
                            <td data-label="Nama Proyek">
                                <strong>{{ $proyek->name_proyek }}</strong>
                            </td>
                            <td data-label="Jenis">
                                <span class="badge bg-light text-dark px-3 py-2">
                                    <i class="fas fa-tag me-1"></i>{{ $proyek->jenis_proyek }}
                                </span>
                            </td>
                            <td data-label="Teknologi">
                                <span class="text-muted">{{ $proyek->teknologi }}</span>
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
                            <td data-label="Aksi">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('proyek.show', $proyek->id) }}" 
                                       class="btn btn-sm btn-info text-white" 
                                       title="Lihat Detail"
                                       style="border-radius: 8px;">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('proyek.edit', $proyek->id) }}" 
                                       class="btn btn-sm btn-warning text-white" 
                                       title="Edit"
                                       style="border-radius: 8px;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('proyek.destroy', $proyek->id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger" 
                                                title="Hapus"
                                                style="border-radius: 8px;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-3">Belum ada data proyek</p>
                                <a href="{{ route('proyek.create') }}" class="btn btn-primary-custom text-white">
                                    <i class="fas fa-plus"></i> Tambah Proyek Pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($proyeks->hasPages())
            <div class="mt-3 d-flex justify-content-center">
                {{ $proyeks->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection