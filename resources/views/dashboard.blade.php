<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Pengaduan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            background: #f5f7fa;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 0 30px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            font-size: 20px;
            font-weight: 700;
            color: #89B4D1;
        }

        .navbar-menu {
            display: flex;
            gap: 10px;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 30px;
        }

        .greeting-card {
            background: linear-gradient(135deg, #A8D8EA 0%, #B8E0E8 100%);
            color: white;
            border-radius: 12px;
            padding: 50px 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(137, 180, 209, 0.15);
        }

        .greeting-card h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .greeting-card .user-info {
            font-size: 16px;
            opacity: 0.95;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.3);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-left: 10px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .card-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #333;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .card p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        .card-action {
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #89B4D1;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #7A9FBD;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #89B4D1;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 13px;
            color: #666;
            font-weight: 500;
        }

        .table-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-top: 30px;
        }

        .table-section h2 {
            color: #89B4D1;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .pengaduan-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pengaduan-table thead {
            background: linear-gradient(135deg, #A8D8EA 0%, #B8E0E8 100%);
        }

        .pengaduan-table th {
            color: white;
            padding: 18px 15px;
            text-align: left;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .pengaduan-table tbody tr {
            border-bottom: 1px solid #E8F0F5;
            transition: all 0.3s ease;
        }

        .pengaduan-table tbody tr:hover {
            background: #F0F8FD;
            box-shadow: inset 0 0 0 1px #A8D8EA;
        }

        .pengaduan-table td {
            padding: 18px 15px;
            font-size: 14px;
            color: #333;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            min-width: 100px;
        }

        .status-pending {
            background: #FFE5CC;
            color: #FF9500;
        }

        .status-diproses {
            background: #CCE5FF;
            color: #4A90E2;
        }

        .status-selesai {
            background: #CCFFD4;
            color: #27AE60;
        }

        .status-ditolak {
            background: #FFD4D4;
            color: #E74C3C;
        }

        .judul-cell {
            font-weight: 600;
            color: #89B4D1;
            max-width: 200px;
            word-break: break-word;
        }

        .empty-state {
            text-align: center;
            padding: 60px 30px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            color: #666;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #999;
            font-size: 14px;
        }

        .row-number {
            background: #E8F0F5;
            color: #89B4D1;
            font-weight: 700;
            text-align: center;
            width: 40px;
            border-radius: 6px;
        }

        .action-btn {
            display: inline-block;
            padding: 6px 12px;
            background: #A8D8EA;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .action-btn:hover {
            background: #89B4D1;
            transform: translateY(-1px);
        }
        .action-group {
            display: flex;
            gap: 8px; /* jarak antar tombol */
            align-items: center;
        }
        .action-group form {
            margin: 0;
        }

    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">📋 Sistem Pengaduan</div>
        <div class="navbar-menu">
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        @if (session('success'))
            <div style="background: #CCFFD4; color: #27AE60; padding: 18px 20px; border-radius: 12px; margin-bottom: 30px; font-weight: 600; border-left: 4px solid #27AE60; box-shadow: 0 4px 12px rgba(39, 174, 96, 0.1);">
                {{ session('success') }}
            </div>
        @endif

        @if(!isset($adminView) || !$adminView)
            <div class="greeting-card">
                <h1>Selamat Datang, {{ Auth::user()->nama }}! 👋</h1>
                <div class="user-info">
                    <span>Username:</span>
                    <strong>{{ Auth::user()->username }}</strong>
                    <span class="user-badge">{{ Auth::user()->role }}</span>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-number">{{ $totalPengaduan }}</div>
                    <div class="stat-label">Total Pengaduan</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">{{ $pendingCount }}</div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">{{ $diprosesCount }}</div>
                    <div class="stat-label">Sedang Diproses</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">{{ $selesaiCount }}</div>
                    <div class="stat-label">Selesai</div>
                </div>
            </div>

            <div class="content-grid">
                <div class="card">
                    <div class="card-icon">📝</div>
                    <h3>Buat Pengaduan</h3>
                    <p>Buat pengaduan baru untuk melaporkan masalah atau keluhan Anda kepada sistem.</p>
                    <div class="card-action">
                        <a href="{{ route('pengaduan.create') }}" class="btn">Buat Pengaduan</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon">📊</div>
                    <h3>Riwayat Pengaduan</h3>
                    <p>Lihat daftar lengkap semua pengaduan yang telah Anda buat sebelumnya.</p>
                    <div class="card-action">
                        <a href="{{ route('pengaduan.index') }}" class="btn">Lihat Riwayat</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon">⚙️</div>
                    <h3>Pengaturan Profil</h3>
                    <p>Kelola informasi profil dan preferensi akun Anda dengan mudah.</p>
                    <div class="card-action">
                        <a href="{{ route('profile.show') }}" class="btn">Konfigurasi</a>
                    </div>
                </div>
            </div>
        @else
            <div class="greeting-card">
                <h1>Selamat Datang, {{ Auth::user()->nama }}! 👋</h1>
                <div class="user-info">
                    <span>Username:</span>
                    <strong>{{ Auth::user()->username }}</strong>
                    <span class="user-badge">{{ Auth::user()->role }}</span>
                </div>
            </div>

            <div class="content-grid">
                <div class="card">
                    <div class="card-icon">📊</div>
                    <h3>Riwayat Pengaduan</h3>
                    <p>Lihat semua riwayat pengaduan yang sudah dilaporkan oleh seluruh pengguna.</p>
                    <div class="card-action">
                        <a href="{{ route('pengaduan.index') }}" class="btn">Lihat Riwayat</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon">⚙️</div>
                    <h3>Pengaturan Profil</h3>
                    <p>Kelola informasi profil admin Anda dan ubah data akun jika diperlukan.</p>
                    <div class="card-action">
                        <a href="{{ route('profile.show') }}" class="btn">Pengaturan Profil</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon">➕</div>
                    <h3>Tambah Pengaduan</h3>
                    <p>Tambahkan pengaduan baru untuk melengkapi riwayat admin.</p>
                    <div class="card-action">
                        <a href="{{ route('pengaduan.create') }}" class="btn">Tambah Pengaduan</a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Tabel Riwayat Pengaduan -->
        <div class="table-section">
            <h2>📋 {{ $adminView ? 'Riwayat Semua Pengaduan' : 'Riwayat Pengaduan Terbaru' }}</h2>

            @if(isset($pengaduan) && count($pengaduan) > 0)
                <div class="table-wrapper">
                    <table class="pengaduan-table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 25%;">Judul Pengaduan</th>
                                <th style="width: 20%;">Isi Laporan</th>
                                <th style="width: 15%;">Tanggal Lapor</th>
                                @if(isset($adminView) && $adminView)
                                    <th style="width: 15%;">Pelapor</th>
                                @endif
                                <th style="width: 15%;">Status</th>
                                <th style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengaduan as $key => $item)
                                <tr>
                                    <td>
                                        <div class="row-number">{{ $key + 1 }}</div>
                                    </td>
                                    <td>
                                        <div class="judul-cell">{{ $item->judul }}</div>
                                    </td>
                                    <td>
                                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            {{ substr($item->isi_laporan, 0, 60) . (strlen($item->isi_laporan) > 60 ? '...' : '') }}
                                        </div>
                                    </td>
                                    <td>
                                        {{ date('d M Y', strtotime($item->tanggal_lapor)) }}
                                    </td>
                                    @if(isset($adminView) && $adminView)
                                        <td>
                                            {{ $item->user?->nama ?? 'Tidak Diketahui' }}
                                        </td>
                                    @endif
                                    <td>
                                        @php
                                            $statusClass = match($item->status) {
                                                'pending' => 'status-pending',
                                                'diproses' => 'status-diproses',
                                                'selesai' => 'status-selesai',
                                                'ditolak' => 'status-ditolak',
                                                default => 'status-pending'
                                            };
                                            $statusLabel = match($item->status) {
                                                'pending' => '⏳ Pending',
                                                'diproses' => '⚙️ Diproses',
                                                'selesai' => '✅ Selesai',
                                                'ditolak' => '❌ Ditolak',
                                                default => '❓ Unknown'
                                            };
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <a href="{{ route('pengaduan.show', $item->id) }}" class="action-btn">👁️</a>

                                        @if(isset($adminView) && $adminView)
                                                <a href="{{ route('pengaduan.edit', $item->id) }}" class="action-btn edit">✏️</a>

                                        <form action="{{ route('pengaduan.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete">🗑️</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <h3>Belum Ada Pengaduan</h3>
                    <p>Anda belum membuat pengaduan apapun. Mulai dengan membuat pengaduan baru di atas! 😊</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>