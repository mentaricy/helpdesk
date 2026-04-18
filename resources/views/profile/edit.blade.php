<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Sistem Pengaduan</title>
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

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .form-header h1 {
            color: #89B4D1;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #666;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #E8F0F5;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #A8D8EA;
            box-shadow: 0 0 0 4px rgba(168, 216, 234, 0.1);
            background: #F8FCFE;
        }

        .form-group input[type="password"]::-webkit-password-text {
            font-family: inherit;
        }

        .info-text {
            background: #F0F8FD;
            padding: 12px 15px;
            border-radius: 6px;
            color: #666;
            font-size: 13px;
            margin-top: 8px;
            border-left: 4px solid #A8D8EA;
        }

        .form-divider {
            border-top: 2px solid #E8F0F5;
            margin: 30px 0;
            padding-top: 30px;
        }

        .section-title {
            color: #89B4D1;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-danger {
            background: #FFE5E5;
            color: #C81E1E;
            border-left: 4px solid #E74C3C;
        }

        .alert ul {
            margin-left: 20px;
            margin-top: 10px;
        }

        .alert li {
            margin-bottom: 5px;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px 20px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-submit {
            background: linear-gradient(135deg, #A8D8EA 0%, #89B4D1 100%);
            color: white;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(137, 180, 209, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-cancel {
            background: #E8F0F5;
            color: #89B4D1;
        }

        .btn-cancel:hover {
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

        .password-requirements {
            background: #F0F8FD;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 12px;
            color: #666;
            border-left: 4px solid #A8D8EA;
        }

        .password-requirements ul {
            margin-left: 20px;
            margin-top: 8px;
        }

        .password-requirements li {
            margin-bottom: 4px;
        }

        .required {
            color: #E74C3C;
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
        <a href="{{ route('profile.show') }}" class="back-link">← Kembali ke Profil</a>

        <div class="form-card">
            <div class="form-header">
                <h1>✏️ Edit Profil</h1>
                <p>Perbarui informasi profil dan keamanan akun Anda</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>⚠️ Terjadi Kesalahan!</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Personal Information Section -->
                <div class="section-title">👤 Informasi Pribadi</div>

                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label for="nama">Nama Lengkap <span class="required">*</span></label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap Anda"
                        value="{{ old('nama', $user->nama) }}"
                        required
                        maxlength="255"
                    >
                    <div class="info-text">
                        💡 Gunakan nama lengkap yang sesuai dengan identitas Anda
                    </div>
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label for="username">Username <span class="required">*</span></label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username Anda"
                        value="{{ old('username', $user->username) }}"
                        required
                        maxlength="255"
                    >
                    <div class="info-text">
                        💡 Username digunakan untuk login ke sistem
                    </div>
                </div>

                <!-- Security Section -->
                <div class="form-divider">
                    <div class="section-title">🔒 Keamanan</div>

                    <!-- Current Password -->
                    <div class="form-group">
                        <label for="password">Password Baru (Opsional)</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Kosongkan jika tidak ingin mengubah password"
                            minlength="6"
                        >
                        <div class="password-requirements">
                            <strong>📋 Persyaratan Password:</strong>
                            <ul>
                                <li>Minimal 6 karakter</li>
                                <li>Gunakan kombinasi huruf besar, huruf kecil, dan angka</li>
                                <li>Jangan gunakan password yang mudah ditebak</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru (Opsional)</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Masukkan ulang password baru"
                            minlength="6"
                        >
                        <div class="info-text">
                            💡 Pastikan password baru Anda sama dengan konfirmasi password
                        </div>
                    </div>
                </div>

                <!-- Role Information -->
                <div class="form-divider">
                    <div class="section-title">🏷️ Informasi Lainnya</div>
                    <div class="form-group">
                        <label>Role Akun</label>
                        <input
                            type="text"
                            value="{{ ucfirst($user->role) }}"
                            disabled
                            style="background: #F0F8FD; cursor: not-allowed;"
                        >
                        <div class="info-text">
                            💡 Role tidak dapat diubah dari profil. Hubungi administrator untuk perubahan role.
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="button-group">
                    <a href="{{ route('profile.show') }}" class="btn btn-cancel">🚫 Batal</a>
                    <button type="submit" class="btn btn-submit">✅ Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
