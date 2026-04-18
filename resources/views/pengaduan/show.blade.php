<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan - Sistem Pengaduan</title>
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
            max-width: 900px;
            margin: 0 auto;
        }

        .detail-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #E8F0F5;
        }

        .detail-header h1 {
            color: #89B4D1;
            font-size: 28px;
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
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

        .detail-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-item {
            padding: 15px;
            background: #F8FCFE;
            border-radius: 8px;
            border-left: 4px solid #A8D8EA;
        }

        .info-label {
            font-size: 12px;
            color: #999;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 16px;
            color: #333;
            font-weight: 600;
        }

        .content-section {
            margin-bottom: 30px;
        }

        .content-section h3 {
            color: #89B4D1;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .content-text {
            color: #555;
            line-height: 1.8;
            padding: 20px;
            background: #F0F8FD;
            border-radius: 8px;
            border-left: 4px solid #A8D8EA;
        }

        .foto-container {
            margin-top: 15px;
        }

        .foto-container img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #E8F0F5;
        }

        .btn {
            flex: 1;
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

        .btn-back {
            background: #E8F0F5;
            color: #89B4D1;
        }

        .btn-back:hover {
            background: #D8E8F0;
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
        <a href="/dashboard" class="back-link">← Kembali ke Dashboard</a>

        <div class="detail-card">
            <div class="detail-header">
                <div>
                    <h1>📋 {{ $pengaduan->judul }}</h1>
                </div>
                <div>
                    @php
                        $statusClass = match($pengaduan->status) {
                            'pending' => 'status-pending',
                            'diproses' => 'status-diproses',
                            'selesai' => 'status-selesai',
                            'ditolak' => 'status-ditolak',
                            default => 'status-pending'
                        };
                        $statusLabel = match($pengaduan->status) {
                            'pending' => '⏳ Pending',
                            'diproses' => '⚙️ Diproses',
                            'selesai' => '✅ Selesai',
                            'ditolak' => '❌ Ditolak',
                            default => '❓ Unknown'
                        };
                    @endphp
                    <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                </div>
            </div>

            <div class="detail-info">
                <div class="info-item">
                    <div class="info-label">📅 Tanggal Lapor</div>
                    <div class="info-value">{{ date('d M Y', strtotime($pengaduan->tanggal_lapor)) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">👤 Dibuat Oleh</div>
                    <div class="info-value">{{ $pengaduan->user->nama }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">📧 Email</div>
                    <div class="info-value">{{ $pengaduan->user->username }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">🏷️ Status</div>
                    <div class="info-value">{{ ucfirst($pengaduan->status) }}</div>
                </div>
            </div>

            <div class="content-section">
                <h3>📝 Isi Laporan</h3>
                <div class="content-text">
                    {{ $pengaduan->isi_laporan }}
                </div>
            </div>

            @if($pengaduan->foto)
                <div class="content-section">
                    <h3>📸 Foto Bukti</h3>
                    <div class="foto-container">
                        <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto pengaduan">
                    </div>
                </div>
            @endif

            <div class="action-buttons">
                <a href="/dashboard" class="btn btn-back">← Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>
