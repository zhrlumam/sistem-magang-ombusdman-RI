<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #334155; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; }
        .header { background-color: #0E5EA8; padding: 40px; text-align: center; }
        .content { padding: 40px; background-color: #ffffff; }
        .footer { background-color: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #94a3b8; }
        .status-badge { display: inline-block; padding: 8px 16px; border-radius: 8px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; font-size: 12px; margin-bottom: 20px; }
        .status-diterima { background-color: #dcfce7; color: #166534; }
        .status-ditolak { background-color: #fee2e2; color: #991b1b; }
        h1 { margin: 0; color: #ffffff; font-size: 24px; }
        .catatan { background-color: #f1f5f9; padding: 20px; border-radius: 12px; margin-top: 20px; font-style: italic; }
        .btn { display: inline-block; background-color: #0E5EA8; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Ombudsman Republik Indonesia</h1>
            <p style="color: rgba(255,255,255,0.7); margin-top: 5px; font-size: 14px;">Perwakilan Jawa Timur</p>
        </div>
        <div class="content">
            <p>Halo, <strong>{{ $pendaftaran->pengguna->nama }}</strong></p>
            
            <p>Terima kasih telah mendaftarkan diri untuk program pemagangan di Ombudsman RI Perwakilan Jawa Timur.</p>

            <div class="status-badge {{ $pendaftaran->status == 'diterima' ? 'status-diterima' : 'status-ditolak' }}">
                Status: {{ $pendaftaran->status }}
            </div>

            @if($pendaftaran->status == 'diterima')
                <p>Selamat! Lamaran pemagangan Anda telah <strong>DITERIMA</strong> untuk penempatan di periode <strong>{{ $pendaftaran->periode->nama_periode }}</strong>.</p>
                <p>Silakan login ke dasbor pendaftaran untuk mengunduh surat penerimaan dan melihat instruksi selanjutnya.</p>
            @else
                <p>Mohon maaf, setelah melalui proses seleksi berkas, pendaftaran Anda saat ini <strong>BELUM DAPAT DITERIMA</strong>.</p>
                <p>Teruslah semangat dan jangan ragu untuk mencoba kembali di periode mendatang.</p>
            @endif

            @if($catatan)
                <div class="catatan">
                    <strong>Catatan dari Petugas Seleksi:</strong><br>
                    "{{ $catatan }}"
                </div>
            @endif

            <div style="text-align: center;">
                <a href="{{ url('/masuk') }}" class="btn text-white">Buka Dasbor Magang</a>
            </div>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Ombudsman RI Jatim. Seluruh hak cipta dilindungi.<br>
            Jl. Ngagel Timur No.56, Surabaya, Jawa Timur.
        </div>
    </div>
</body>
</html>
