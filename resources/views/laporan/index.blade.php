@extends('layouts.app')

@section('title', 'Laporan Proyek')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Laporan Proyek Saya</h3>
        <a href="{{ route('laporan.print') }}" target="_blank" class="btn btn-success">
            <i class="fas fa-print"></i> Cetak Laporan
        </a>
    </div>

    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <h5 class="m-0 text-primary">Daftar Proyek</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Proyek</th>
                            <th>Jenis</th>
                            <th>Teknologi</th>
                            <th>Status</th>
                            <th>Tgl Mulai</th>
                            <th>Tgl Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proyeks as $index => $proyek)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $proyek->name_proyek }}</td>
                            <td>{{ $proyek->jenis_proyek }}</td>
                            <td>{{ $proyek->teknologi }}</td>
                            <td>{{ $proyek->status_proyek }}</td>
                            <td>{{ $proyek->tanggal_mulai->format('d M Y') }}</td>
                            <td>{{ $proyek->tanggal_selesai ? $proyek->tanggal_selesai->format('d M Y') : '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data proyek untuk dilaporkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection