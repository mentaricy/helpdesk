<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Sistem Pengaduan</title>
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
            max-width: 800px;
            margin: 0 auto;
        }

        .profile-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px solid #E8F0F5;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A8D8EA 0%, #89B4D1 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(137, 180, 209, 0.2);
        }

        .profile-header h1 {
            color: #89B4D1;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .profile-header p {
            color: #999;
            font-size: 14px;
        }

        .profile-info {
            background: #F8FCFE;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .info-group {
            margin-bottom: 25px;
        }

        .info-group:last-child {
            margin-bottom: 0;
        }

        .info-label {
            display: block;
            font-size: 12px;
            color: #999;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .info-value {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 16px;
            color: #333;
            font-weight: 600;
        }

        .info-icon {
            font-size: 24px;
            color: #89B4D1;
        }

        .role-badge {
            display: inline-block;
            padding: 6px 14px;
            background: #A8D8EA;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .section-title {
            color: #89B4D1;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .stat-box {
            background: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            border: 2px solid #E8F0F5;
            transition: all 0.3s ease;
        }

        .stat-box:hover {
            border-color: #A8D8EA;
            background: #F8FCFE;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #89B4D1;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 12px;
            color: #666;
            font-weight: 600;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success {
            background: #CCFFD4;
            color: #27AE60;
            border-left: 4px solid #27AE60;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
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

        .btn-edit {
            background: linear-gradient(135deg, #A8D8EA 0%, #89B4D1 100%);
            color: white;
        }

        .btn-edit:hover {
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

        .info-divider {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .divider-item {
            padding: 15px;
            background: white;
            border-radius: 8px;
            border-left: 4px solid #A8D8EA;
        }

        .divider-label {
            font-size: 12px;
            color: #999;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .divider-value {
            font-size: 16px;
            color: #333;
            font-weight: 600;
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

        <div class="profile-card">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-avatar">👤</div>
                <h1>{{ $user->nama }}</h1>
                <p>Profil Pengguna Sistem Pengaduan</p>
                <span class="role-badge">{{ $user->role }}</span>
            </div>

            <!-- Profile Information -->
            <div class="profile-info">
                <div class="info-divider">
                    <div class="divider-item">
                        <div class="divider-label">📝 Nama Lengkap</div>
                        <div class="divider-value">{{ $user->nama }}</div>
                    </div>
                    <div class="divider-item">
                        <div class="divider-label">👤 Username</div>
                        <div class="divider-value">{{ $user->username }}</div>
                    </div>
                    <div class="divider-item">
                        <div class="divider-label">🏷️ Role</div>
                        <div class="divider-value" style="text-transform: capitalize;">{{ $user->role }}</div>
                    </div>
                    <div class="divider-item">
                        <div class="divider-label">🆔 ID User</div>
                        <div class="divider-value">#{{ $user->id }}</div>
                    </div>
                </div>
            </div>

            <!-- Security Info -->
            <div class="section-title">🔒 Keamanan</div>
            <div class="profile-info">
                <div class="info-group">
                    <div class="info-label">🔐 Status Password</div>
                    <div class="info-value">
                        ✅ <span>Password Terlindungi</span>
                    </div>
                </div>
                <div class="info-group">
                    <p style="color: #666; font-size: 13px; margin-top: 10px;">
                        💡 Pastikan Anda menggunakan password yang kuat dan tidak membagikannya kepada siapapun.
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="button-group">
                <a href="/dashboard" class="btn btn-back">🚫 Batal</a>
                <a href="{{ route('profile.edit') }}" class="btn btn-edit">✏️ Edit Profil</a>
            </div>
        </div>
    </div>
</body>
</html>
