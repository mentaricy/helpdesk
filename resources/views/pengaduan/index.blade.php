<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengaduan - Sistem Pengaduan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8f0f5 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 0 30px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            border-radius: 12px;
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
        }

        .logout-btn:hover {
            background: #c82333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-title h1 {
            color: #89B4D1;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .header-title p {
            color: #999;
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-create {
            background: linear-gradient(135deg, #A8D8EA 0%, #89B4D1 100%);
            color: white;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(137, 180, 209, 0.3);
        }

        .btn-back {
            background: #E8F0F5;
            color: #89B4D1;
        }

        .btn-back:hover {
            background: #D8E8F0;
        }

        .table-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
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

        .empty-state {
            text-align: center;
            padding: 80px 30px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            color: #666;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #999;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .empty-state-btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #A8D8EA 0%, #89B4D1 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .empty-state-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(137, 180, 209, 0.3);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #E8F0F5;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 10px 14px;
            background: white;
            border: 1px solid #E8F0F5;
            border-radius: 6px;
            color: #89B4D1;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .pagination a:hover {
            background: #E8F0F5;
            border-color: #A8D8EA;
        }

        .pagination .active {
            background: #89B4D1;
            color: white;
            border-color: #89B4D1;
        }

        .pagination .disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .back-link {
            color: #89B4D1;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            gap: 12px;
        }

        .filter-section {
            background: #F8FCFE;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
            border-left: 4px solid #A8D8EA;
        }

        .filter-section label {
            font-weight: 600;
            color: #333;
            font-size: 13px;
        }

        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #A8D8EA;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .stat-label {
            font-size: 12px;
            color: #999;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #89B4D1;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">📋 Sistem Pengaduan</div>
        <div class="navbar-menu">
            <a href="/dashboard" style="color: #89B4D1; text-decoration: none; font-weight: 600; padding: 10px 15px; border-radius: 6px; transition: all 0.3s; margin-right: 10px;" onmouseover="this.style.background='#F0F8FD'" onmouseout="this.style.background=''">← Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <a href="/dashboard" class="back-link">← Kembali ke Dashboard</a>

        <div class="header-section">
            <div class="header-title">
                <h1>📊 Riwayat Pengaduan</h1>
                <p>{{ auth()->user()->role === 'admin' ? 'Lihat daftar lengkap semua pengaduan seluruh pengguna.' : 'Lihat daftar lengkap semua pengaduan yang telah Anda buat.' }}</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('pengaduan.create') }}" class="btn btn-create">➕ Buat Pengaduan Baru</a>
                <a href="/dashboard" class="btn btn-back">← Kembali</a>
            </div>
        </div>

        <!-- Statistics Summary -->
        @php
            $allPengaduan = auth()->user()->role === 'admin'
                ? \App\Models\Pengaduan::all()
                : \App\Models\Pengaduan::where('id_user', auth()->id())->get();
            $total = $allPengaduan->count();
            $pending = $allPengaduan->where('status', 'pending')->count();
            $diproses = $allPengaduan->where('status', 'diproses')->count();
            $selesai = $allPengaduan->where('status', 'selesai')->count();
        @endphp

        <div class="stats-summary">
            <div class="stat-card">
                <div class="stat-label">📋 Total Pengaduan</div>
                <div class="stat-value">{{ $total }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">⏳ Menunggu</div>
                <div class="stat-value">{{ $pending }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">⚙️ Diproses</div>
                <div class="stat-value">{{ $diproses }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">✅ Selesai</div>
                <div class="stat-value">{{ $selesai }}</div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            @if($pengaduan->count() > 0)
                <div class="table-wrapper">
                    <table class="pengaduan-table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 25%;">Judul Pengaduan</th>
                                <th style="width: 20%;">Isi Laporan</th>
                                <th style="width: 15%;">Tanggal Lapor</th>
                                <th style="width: 20%;">Status</th>
                                <th style="width: 15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengaduan as $key => $item)
                                <tr>
                                    <td>
                                        <div class="row-number">{{ $pengaduan->firstItem() + $key }}</div>
                                    </td>
                                    <td>
                                        <div class="judul-cell">{{ $item->judul }}</div>
                                    </td>
                                    <td>
                                        <div style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            {{ substr($item->isi_laporan, 0, 40) . (strlen($item->isi_laporan) > 40 ? '...' : '') }}
                                        </div>
                                    </td>
                                    <td>
                                        {{ date('d M Y', strtotime($item->tanggal_lapor)) }}
                                    </td>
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
                                        <a href="{{ route('pengaduan.show', $item->id) }}" class="action-btn">👁️ Lihat</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($pengaduan->hasPages())
                    <div class="pagination">
                        @if ($pengaduan->onFirstPage())
                            <span class="disabled">← Sebelumnya</span>
                        @else
                            <a href="{{ $pengaduan->previousPageUrl() }}">← Sebelumnya</a>
                        @endif

                        @foreach ($pengaduan->getUrlRange(1, $pengaduan->lastPage()) as $page => $url)
                            @if ($page == $pengaduan->currentPage())
                                <span class="active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($pengaduan->hasMorePages())
                            <a href="{{ $pengaduan->nextPageUrl() }}">Selanjutnya →</a>
                        @else
                            <span class="disabled">Selanjutnya →</span>
                        @endif
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <h3>Belum Ada Pengaduan</h3>
                    <p>Anda belum membuat pengaduan apapun. Mulai dengan membuat pengaduan baru sekarang!</p>
                    <a href="{{ route('pengaduan.create') }}" class="empty-state-btn">➕ Buat Pengaduan Pertama Saya</a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
