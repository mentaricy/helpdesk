<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan - Sistem Pengaduan</title>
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

        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }

        .file-upload-area {
            border: 2px dashed #A8D8EA;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            background: #F8FCFE;
        }

        .file-upload-area:hover {
            border-color: #89B4D1;
            background: #F0F8FD;
        }

        .file-upload-area input[type="file"] {
            display: none;
        }

        .file-upload-icon {
            font-size: 50px;
            margin-bottom: 15px;
        }

        .file-upload-text h3 {
            color: #89B4D1;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .file-upload-text p {
            color: #999;
            font-size: 13px;
        }

        .file-name {
            margin-top: 15px;
            padding: 10px 15px;
            background: #E8F0F5;
            border-radius: 6px;
            color: #666;
            font-size: 13px;
            display: none;
        }

        .file-name.show {
            display: block;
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

        .character-count {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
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
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">📋 Sistem Pengaduan</div>
        <div class="navbar-menu">
            <a href="/dashboard" style="color: #89B4D1; text-decoration: none; font-weight: 600; padding: 10px 15px; border-radius: 6px; transition: all 0.3s; margin-right: 10px;" onmouseover="this.style.background='#F0F8FD'" onmouseout="this.style.background=''">← Kembali</a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h1>📝 Buat Pengaduan Baru</h1>
                <p>Laporkan masalah atau keluhan Anda untuk ditindaklanjuti oleh pihak yang berwenang</p>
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

            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Judul -->
                <div class="form-group">
                    <label for="judul">Judul Pengaduan <span style="color: #E74C3C;">*</span></label>
                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        placeholder="Contoh: Jalan Rusak di Depan Rumah"
                        value="{{ old('judul') }}"
                        required
                        maxlength="255"
                    >
                    <div class="info-text">
                        💡 Berikan judul yang singkat dan jelas tentang masalah Anda
                    </div>
                </div>

                <!-- Isi Laporan -->
                <div class="form-group">
                    <label for="isi_laporan">Isi Laporan <span style="color: #E74C3C;">*</span></label>
                    <textarea
                        id="isi_laporan"
                        name="isi_laporan"
                        placeholder="Jelaskan secara detail tentang masalah yang Anda alami... (minimal 10 karakter)"
                        required
                        minlength="10"
                        onkeyup="updateCharCount()"
                    >{{ old('isi_laporan') }}</textarea>
                    <div class="character-count">
                        <span id="char-count">0</span> / 5000 karakter
                    </div>
                    <div class="info-text">
                        📌 Semakin detail penjelasan Anda, semakin mudah kami menyelesaikan masalah ini
                    </div>
                </div>

                <!-- Upload Foto -->
                <div class="form-group">
                    <label>Upload Foto (Opsional)</label>
                    <div class="file-upload-area" onclick="document.getElementById('foto-input').click();">
                        <input
                            type="file"
                            id="foto-input"
                            name="foto"
                            accept="image/*"
                            onchange="handleFileSelect(event)"
                        >
                        <div class="file-upload-icon">📸</div>
                        <div class="file-upload-text">
                            <h3>Klik atau Drag & Drop Foto</h3>
                            <p>Format: JPEG, PNG, GIF (Max: 2MB)</p>
                        </div>
                    </div>
                    <div class="file-name" id="file-name"></div>
                    <div class="info-text">
                        📸 Foto akan membantu kami memahami masalah dengan lebih baik
                    </div>
                </div>

                <!-- Buttons -->
                <div class="button-group">
                    <a href="/dashboard" class="btn btn-cancel">🚫 Batal</a>
                    <button type="submit" class="btn btn-submit">✅ Kirim Pengaduan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function handleFileSelect(event) {
            const file = event.target.files[0];
            const fileNameDiv = document.getElementById('file-name');

            if (file) {
                const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                const maxSize = 2 * 1024 * 1024; // 2MB

                if (!validTypes.includes(file.type)) {
                    alert('❌ Format file tidak didukung. Gunakan JPEG, PNG, atau GIF');
                    event.target.value = '';
                    fileNameDiv.classList.remove('show');
                    return;
                }

                if (file.size > maxSize) {
                    alert('❌ Ukuran file terlalu besar. Maksimal 2MB');
                    event.target.value = '';
                    fileNameDiv.classList.remove('show');
                    return;
                }

                fileNameDiv.textContent = '✅ ' + file.name + ' (' + (file.size / 1024).toFixed(2) + ' KB)';
                fileNameDiv.classList.add('show');
            } else {
                fileNameDiv.classList.remove('show');
            }
        }

        function updateCharCount() {
            const textarea = document.getElementById('isi_laporan');
            const count = textarea.value.length;
            document.getElementById('char-count').textContent = Math.min(count, 5000);

            if (count > 5000) {
                textarea.value = textarea.value.substring(0, 5000);
            }
        }

        // Drag and drop
        const uploadArea = document.querySelector('.file-upload-area');

        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#89B4D1';
            uploadArea.style.background = '#E8F0F5';
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.style.borderColor = '#A8D8EA';
            uploadArea.style.background = '#F8FCFE';
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#A8D8EA';
            uploadArea.style.background = '#F8FCFE';

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('foto-input').files = files;
                handleFileSelect({ target: { files: files } });
            }
        });
    </script>
</body>
</html>
