
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem - PKLConnect</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #263445;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #172b4d;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin: 0 12px 8px;
        }

        .brand-subtitle {
            font-size: 12px;
            color: #c4d2e5;
            margin: 0 12px 35px;
        }

        .menu-title {
            font-size: 11px;
            color: #9fb2cc;
            margin: 20px 12px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px 14px;
            margin-bottom: 7px;
            color: #dce7f2;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #31527e;
            color: white;
        }

        .main {
            flex: 1;
            padding: 35px;
            min-width: 0;
        }

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 26px;
            margin-bottom: 8px;
            color: #172b4d;
        }

        .header p {
            color: #718096;
            font-size: 14px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #e5f7ed;
            color: #18794e;
            border: 1px solid #b7e4ca;
        }

        .alert-error {
            background: #fdeaea;
            color: #b42318;
            border: 1px solid #f5c2c0;
        }

        .form-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 2px 10px rgba(23, 43, 77, 0.06);
        }

        .section-heading {
            padding-bottom: 17px;
            margin-bottom: 22px;
            border-bottom: 1px solid #e8edf3;
        }

        .section-heading h2 {
            color: #172b4d;
            font-size: 18px;
            margin-bottom: 6px;
        }

        .section-heading p {
            color: #8793a3;
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #34445a;
        }

        .form-group input {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #d8e0e9;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            color: #34445a;
            background: white;
        }

        .form-group input:focus {
            border-color: #6c9bcf;
            box-shadow: 0 0 0 3px rgba(108, 155, 207, 0.13);
        }

        .error-text {
            color: #c0392b;
            font-size: 12px;
        }

        .button-area {
            display: flex;
            justify-content: flex-end;
            margin-top: 25px;
        }

        .btn-save {
            border: none;
            background: #315b8c;
            color: white;
            padding: 12px 22px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-save:hover {
            background: #24476f;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 190px;
            }

            .main {
                padding: 22px;
            }
        }

        @media (max-width: 600px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .main {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">PKLConnect</div>
        <div class="brand-subtitle">Sistem Informasi PKL</div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.siswa') }}">Data Siswa</a>
            <a href="{{ route('admin.guru') }}">Data Guru</a>
            <a href="{{ route('admin.dudi') }}">Perusahaan PKL</a>
            <a href="{{ route('admin.penempatan') }}">Penempatan PKL</a>
            <a href="{{ route('admin.laporan') }}">Laporan Sekolah</a>
            <a href="{{ route('admin.pengaturan') }}" class="active">Pengaturan</a>
        </nav>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="header">
            <h1>Pengaturan Sistem</h1>
            <p>Kelola identitas sekolah dan pengaturan pelaksanaan PKL.</p>
        </div>


        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Pengaturan belum berhasil disimpan.</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('admin.pengaturan.simpan') }}" method="POST">
            @csrf

            <!-- IDENTITAS SEKOLAH -->
            <section class="form-card">

                <div class="section-heading">
                    <h2>Identitas Sekolah & Tahun Ajaran</h2>
                    <p>Atur informasi identitas sekolah yang digunakan pada sistem.</p>
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="nama_sekolah">Nama Sekolah</label>

                        <input
                            type="text"
                            id="nama_sekolah"
                            name="nama_sekolah"
                            value="{{ old('nama_sekolah', $dataPengaturan['nama_sekolah'] ?? '') }}"
                            placeholder="Masukkan nama sekolah"
                            required
                        >

                        @error('nama_sekolah')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tahun_ajaran">Tahun Ajaran Aktif</label>

                        <input
                            type="text"
                            id="tahun_ajaran"
                            name="tahun_ajaran"
                            value="{{ old('tahun_ajaran', $dataPengaturan['tahun_ajaran'] ?? '') }}"
                            placeholder="Contoh: 2026/2027"
                            required
                        >

                        @error('tahun_ajaran')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

            </section>


            <!-- PERIODE DAN JAM ABSENSI -->
            <section class="form-card">

                <div class="section-heading">
                    <h2>Periode & Jam Absensi PKL</h2>
                    <p>Atur periode pelaksanaan PKL dan batas waktu kehadiran siswa.</p>
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="tanggal_mulai_pkl">Mulai PKL</label>

                        <input
                            type="date"
                            id="tanggal_mulai_pkl"
                            name="tanggal_mulai_pkl"
                            value="{{ old('tanggal_mulai_pkl', $dataPengaturan['tanggal_mulai_pkl'] ?? '') }}"
                            required
                        >

                        @error('tanggal_mulai_pkl')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tanggal_selesai_pkl">Selesai PKL</label>

                        <input
                            type="date"
                            id="tanggal_selesai_pkl"
                            name="tanggal_selesai_pkl"
                            value="{{ old('tanggal_selesai_pkl', $dataPengaturan['tanggal_selesai_pkl'] ?? '') }}"
                            required
                        >

                        @error('tanggal_selesai_pkl')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="batas_jam_masuk">Batas Jam Masuk</label>

                        <input
                            type="time"
                            id="batas_jam_masuk"
                            name="batas_jam_masuk"
                            value="{{ old('batas_jam_masuk', $dataPengaturan['batas_jam_masuk'] ?? '') }}"
                            required
                        >

                        @error('batas_jam_masuk')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="button-area">
                    <button type="submit" class="btn-save">
                        Simpan Pengaturan
                    </button>
                </div>

            </section>

        </form>

    </main>

</div>

</body>
</html>
