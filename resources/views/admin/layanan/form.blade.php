<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $layanan ? 'Edit' : 'Tambah' }} Layanan — Hendra Motor</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Barlow',sans-serif; background:#111; color:#fff; display:flex; flex-direction:column; min-height:100vh; }

        .header {
            background:#0d0d0d; border-bottom:1px solid #222;
            padding:16px 28px; display:flex;
            align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:10;
        }
        .header h1 { font-size:16px; font-weight:700; }
        .header h1 span { color:#e87722; }
        .logout-btn {
            background:transparent; border:1px solid #333;
            color:#888; padding:7px 16px; border-radius:8px;
            font-size:13px; cursor:pointer; font-family:'Barlow',sans-serif;
        }
        .logout-btn:hover { border-color:#e87722; color:#e87722; }

        .layout { display:flex; flex:1; }

        .sidebar {
            width:220px; background:#0d0d0d; border-right:1px solid #222;
            padding:20px 0; flex-shrink:0;
        }
        .sidebar-label {
            font-size:10px; font-weight:700; letter-spacing:1px;
            color:#444; padding:0 20px; margin-bottom:8px; margin-top:16px;
        }
        .sidebar a {
            display:flex; align-items:center; gap:10px;
            padding:10px 20px; font-size:13px; color:#888;
            text-decoration:none; transition:all 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background:#1a1a1a; color:#fff; border-left:2px solid #e87722;
        }
        .sidebar a .icon { font-size:15px; }

        .content { flex:1; padding:28px; }

        .page-header {
            display:flex; align-items:center; gap:16px; margin-bottom:28px;
        }
        .back-link {
            color:#555; text-decoration:none; font-size:13px;
        }
        .back-link:hover { color:#e87722; }
        .page-title { font-size:20px; font-weight:700; }

        .form-card {
            background:#1a1a1a; border:1px solid #2a2a2a;
            border-radius:12px; padding:28px; max-width:640px;
        }

        .form-group { margin-bottom:20px; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:20px; }

        label {
            display:block; font-size:11px; font-weight:700;
            letter-spacing:.5px; color:#888; text-transform:uppercase;
            margin-bottom:8px;
        }

        input[type=text], input[type=number], textarea {
            width:100%; background:#111; border:1px solid #2a2a2a;
            border-radius:8px; padding:10px 14px; font-size:14px;
            font-family:'Barlow',sans-serif; color:#fff; outline:none;
            transition:border-color 0.2s;
        }
        input:focus, textarea:focus { border-color:#e87722; }
        input::placeholder, textarea::placeholder { color:#3a3a3a; }
        textarea { resize:vertical; min-height:100px; }

        .checkbox-wrap {
            display:flex; align-items:center; gap:10px; cursor:pointer;
        }
        .checkbox-wrap input[type=checkbox] {
            width:18px; height:18px; accent-color:#e87722; cursor:pointer;
        }
        .checkbox-wrap span { font-size:14px; color:#ccc; }

        .alert-error {
            background:#2a1010; border:1px solid #5a1e1e;
            color:#f87171; border-radius:8px;
            padding:12px 14px; font-size:13px; margin-bottom:20px;
        }
        .alert-error ul { padding-left:16px; }

        .form-actions { display:flex; gap:12px; margin-top:8px; }
        .btn-save {
            background:#e87722; color:#fff; border:none;
            padding:11px 28px; border-radius:8px; font-size:14px;
            font-weight:700; font-family:'Barlow',sans-serif;
            cursor:pointer; transition:background 0.2s;
        }
        .btn-save:hover { background:#d06518; }
        .btn-cancel {
            background:transparent; border:1px solid #333;
            color:#888; padding:11px 24px; border-radius:8px;
            font-size:14px; font-family:'Barlow',sans-serif;
            cursor:pointer; text-decoration:none; display:inline-flex;
            align-items:center; transition:all 0.2s;
        }
        .btn-cancel:hover { border-color:#e87722; color:#e87722; }

        .icon-preview {
            font-size:32px; margin-top:8px; min-height:40px;
        }
    </style>
</head>
<body>

<header class="header">
    <h1>HENDRA <span>MOTOR</span> — Admin Panel</h1>
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</header>

<div class="layout">
    <aside class="sidebar">
        <div class="sidebar-label">MENU</div>
        <a href="{{ route('admin.dashboard') }}">
            <span class="icon">📊</span> Dashboard
        </a>
        <a href="{{ route('admin.layanan.index') }}" class="active">
            <span class="icon">🔧</span> Layanan
        </a>
    </aside>

    <main class="content">

        <div class="page-header">
            <a href="{{ route('admin.layanan.index') }}" class="back-link">← Kembali</a>
            <div class="page-title">{{ $layanan ? 'Edit Layanan' : 'Tambah Layanan' }}</div>
        </div>

        @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="form-card">
            <form action="{{ $layanan ? route('admin.layanan.update', $layanan) : route('admin.layanan.store') }}" method="POST">
                @csrf
                @if($layanan)
                    @method('PUT')
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label for="icon">Icon (Emoji)</label>
                        <input type="text" id="icon" name="icon"
                               value="{{ old('icon', $layanan->icon ?? '') }}"
                               placeholder="🔧"
                               maxlength="5"
                               oninput="document.getElementById('icon-preview').textContent = this.value">
                        <div class="icon-preview" id="icon-preview">{{ old('icon', $layanan->icon ?? '') }}</div>
                    </div>
                    <div class="form-group">
                        <label for="urutan">Urutan Tampil</label>
                        <input type="number" id="urutan" name="urutan"
                               value="{{ old('urutan', $layanan->urutan ?? '') }}"
                               placeholder="1" min="1">
                    </div>
                </div>

                <div class="form-group">
                    <label for="nama">Nama Layanan</label>
                    <input type="text" id="nama" name="nama"
                           value="{{ old('nama', $layanan->nama ?? '') }}"
                           placeholder="Contoh: Servis Berkala" required>
                </div>

                <div class="form-group">
                    <label for="desc">Deskripsi</label>
                    <textarea id="desc" name="desc"
                              placeholder="Jelaskan layanan ini...">{{ old('desc', $layanan->desc ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="harga">Harga</label>
                    <input type="text" id="harga" name="harga"
                           value="{{ old('harga', $layanan->harga ?? '') }}"
                           placeholder="Mulai Rp 35.000">
                </div>

                <div class="form-group">
                    <label class="checkbox-wrap">
                        <input type="checkbox" name="status" value="1"
                               {{ old('status', $layanan->status ?? true) ? 'checked' : '' }}>
                        <span>Tampilkan di halaman utama (Aktif)</span>
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        {{ $layanan ? 'Simpan Perubahan' : 'Tambah Layanan' }}
                    </button>
                    <a href="{{ route('admin.layanan.index') }}" class="btn-cancel">Batal</a>
                </div>

            </form>
        </div>

    </main>
</div>

</body>
</html>
