<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Pendaftaran Magang - Ombudsman RI Jatim</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 40px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 12px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f8fafc; font-weight: bold; text-transform: uppercase; font-size: 9px; }
        .status-diterima { color: #166534; font-weight: bold; }
        .status-ditolak { color: #991b1b; font-weight: bold; }
        .footer { margin-top: 50px; text-align: right; }
        .footer p { margin: 0; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
        .btn-print {
            background-color: #0E5EA8;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: right;">
        <button onclick="window.print()" class="btn-print">Cetak Sekarang (PDF)</button>
        <button onclick="window.history.back()" style="background:#64748b; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; font-weight:bold;">Kembali</button>
    </div>

    <div class="header">
        <h1>Ombudsman Republik Indonesia</h1>
        <p>Perwakilan Jawa Timur</p>
        <p style="font-size: 10px; color: #991b1b;">Jl. Ngagel Timur No.56, Surabaya, Jawa Timur</p>
        <h2 style="margin-top: 30px; font-size: 14px; border-bottom: 1px solid #eee; display: inline-block; padding-bottom: 5px;">Laporan Rekapitulasi Pendaftaran Magang</h2>
    </div>

    <p>Tanggal Laporan: <strong>{{ date('d F Y') }}</strong></p>

    <table>
        <thead>
            <tr>
                <th style="width: 30px; text-align: center;">No</th>
                <th>Nama Mahasiswa</th>
                <th>Institusi</th>
                <th>Program Studi</th>
                <th>Periode</th>
                <th style="text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftaran as $key => $p)
            <tr>
                <td style="text-align: center;">{{ $key + 1 }}</td>
                <td style="font-weight: bold;">{{ $p->pengguna?->nama ?? 'Dihapus' }}</td>
                <td>{{ $p->pengguna?->profil?->kampus ?? '-' }}</td>
                <td>{{ $p->pengguna?->profil?->prodi ?? '-' }}</td>
                <td>{{ $p->periode?->nama_periode ?? 'Dihapus' }}</td>
                <td style="text-align: center;">
                    <span class="{{ $p->status == 'diterima' ? 'status-diterima' : ($p->status == 'ditolak' ? 'status-ditolak' : '') }}">
                        {{ strtoupper($p->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Surabaya, {{ date('d F Y') }}</p>
        <p style="margin-top: 60px; font-weight: bold;">Bagian Administrasi Seleksi</p>
        <p>Ombudsman RI Jatim</p>
    </div>

    <script>
        // Otomatis buka dialog print saat halaman dimuat
        window.onload = function() {
            // window.print(); // Aktifkan jika ingin langsung print
        }
    </script>
</body>
</html>
