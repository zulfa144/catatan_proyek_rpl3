<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Proyek - {{ $user->name }}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
        }
        .header-laporan {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .info-siswa {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f2f2f2;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                font-size: 10pt;
            }
        }
    </style>
</head>
<body>

    <div class="container mt-4">
        <!-- Tombol Print (Tidak akan ikut tercetak di kertas) -->
        <div class="no-print mb-3 text-end">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Print Halaman Ini
            </button>
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Header Laporan -->
        <div class="header-laporan">
            <h2>LAPORAN CATATAN PROYEK SISWA RPL</h2>
        </div>

        <!-- Info Siswa -->
        <div class="info-siswa">
            <p><strong>Nama Siswa:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Tanggal Cetak:</strong> {{ date('d F Y, H:i') }} WIB</p>
        </div>

        <!-- Tabel Laporan -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Nama Proyek</th>
                    <th style="width: 15%;">Jenis</th>
                    <th style="width: 20%;">Teknologi</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 12%;">Tgl Mulai</th>
                    <th style="width: 13%;">Tgl Selesai</th>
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
                    <td colspan="7" class="text-center">Tidak ada data proyek.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Tanda Tangan (Opsional, untuk mempercantik laporan) -->
        <div class="row mt-5">
            <div class="col-6 text-center">
                <p>Mengetahui,</p>
                <br><br><br>
                <p><strong>Guru RPL</strong></p>
            </div>
            <div class="col-6 text-center">
                <p>Dibuat oleh,</p>
                <br><br><br>
                <p><strong>{{ $user->name }}</strong></p>
            </div>
        </div>
    </div>

    <!-- Script untuk auto print saat halaman dibuka (opsional) -->
    <script>
        // window.print(); // Hapus tanda komentar (//) jika ingin otomatis print saat halaman dibuka
    </script>
</body>
</html>