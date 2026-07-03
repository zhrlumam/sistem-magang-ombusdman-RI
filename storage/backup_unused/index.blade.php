@extends('layouts.dashboard')

@section('title', 'Dashboard Utama')
@section('header_title', 'Selamat Datang, ' . explode(' ', $pengguna->nama)[0] . '!')

@section('styles')
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s;
            border: 1px solid #f8fafc;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .icon-blue { background: #e0f2fe; color: #0ea5e9; }
        .icon-amber { background: #fef3c7; color: #d97706; }
        .icon-green { background: #dcfce7; color: #16a34a; }
        .icon-purple { background: #f3e8ff; color: #9333ea; }

        .stat-info h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .stat-info p {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .welcome-card {
            background: linear-gradient(135deg, var(--primary) 0%, #075985 100%);
            color: white;
            padding: 40px;
            border-radius: 24px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .welcome-card h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
            z-index: 2;
            position: relative;
        }

        .welcome-card p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            z-index: 2;
            position: relative;
        }

        .welcome-card img {
            position: absolute;
            right: 40px;
            bottom: -20px;
            width: 250px;
            opacity: 0.2;
            z-index: 1;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .section-header h3 {
            font-size: 1.2rem;
            font-weight: 700;
        }

        .recent-table {
            background: white;
            border-radius: 20px;
            padding: 10px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px;
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 600;
            border-bottom: 1px solid #f1f5f9;
        }

        td {
            padding: 15px;
            font-size: 0.9rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-warning { background: #fef3c7; color: #d97706; }
    </style>
@endsection

@section('content')
    <!-- Welcome Banner -->
    <div class="welcome-card shadow-lg">
        <h1 class="font-bold">Halo, {{ explode(' ', $pengguna->nama)[0] }}! 👋</h1>
        <p class="font-medium">Selamat datang di sistem manajemen magang internal Ombudsman RI Perwakilan Jawa Timur. Pantau progres pendaftaran dan aktivitas peserta magang di sini.</p>
        <i class="fa-solid fa-building-columns" style="position: absolute; right: 40px; top: 50%; transform: translateY(-50%); font-size: 10rem; opacity: 0.1;"></i>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="fa-solid fa-file-export"></i>
            </div>
            <div class="stat-info">
                <h3>12</h3>
                <p>Pendaftaran Baru</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-amber">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div class="stat-info">
                <h3>8</h3>
                <p>Menunggu Review</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div class="stat-info">
                <h3>24</h3>
                <p>Peserta Aktif</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-purple">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div class="stat-info">
                <h3>156</h3>
                <p>Alumni Magang</p>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="section-header">
        <h3>Pendaftaran Terbaru</h3>
        <a href="#" style="color: var(--secondary); text-decoration: none; font-size: 0.9rem; font-weight: 600;">Lihat Semua</a>
    </div>

    <div class="recent-table border border-gray-100">
        <table>
            <thead>
                <tr class="bg-gray-50/50">
                    <th class="text-[10px] font-bold uppercase tracking-widest px-8">MAHASISWA</th>
                    <th class="text-[10px] font-bold uppercase tracking-widest px-8">INSTITUSI</th>
                    <th class="text-[10px] font-bold uppercase tracking-widest px-8">PERIODE MAGANG</th>
                    <th class="text-[10px] font-bold uppercase tracking-widest px-8">TANGGAL DAFTAR</th>
                    <th class="text-[10px] font-bold uppercase tracking-widest px-8">STATUS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-8 py-4 text-sm font-bold text-gray-900">Ahmad Fauzi</td>
                    <td class="px-8 py-4 text-sm text-gray-600">Universitas Airlangga</td>
                    <td class="px-8 py-4 text-sm text-gray-600">Batch Genap 2026</td>
                    <td class="px-8 py-4 text-sm text-gray-500">08 Apr 2026</td>
                    <td class="px-8 py-4"><span class="badge badge-warning text-[10px] font-bold uppercase tracking-widest">Menunggu Review</span></td>
                </tr>
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-8 py-4 text-sm font-bold text-gray-900">Siti Aminah</td>
                    <td class="px-8 py-4 text-sm text-gray-600">ITS Surabaya</td>
                    <td class="px-8 py-4 text-sm text-gray-600">Batch Genap 2026</td>
                    <td class="px-8 py-4 text-sm text-gray-500">07 Apr 2026</td>
                    <td class="px-8 py-4"><span class="badge badge-warning text-[10px] font-bold uppercase tracking-widest">Menunggu Review</span></td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
