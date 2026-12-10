
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Negeri 2 Kota Mojokerto | PKLConnect</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #172B4D;
            --blue: #315B91;
            --sky: #6C9BCF;
            --light: #EAF1F8;
            --text: #253750;
            --muted: #718096;
            --white: #fff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            background: white;
        }

        a { text-decoration: none; }

        .container {
            width: min(1160px, 90%);
            margin: auto;
        }

        /* NAVBAR */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 99;
            background: white;
            border-bottom: 1px solid #e8edf4;
        }

        .nav-inner {
            height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--navy);
            color: white;
            font-weight: 800;
            font-size: 19px;
        }

        .brand-name strong {
            display: block;
            color: var(--navy);
            font-size: 13px;
            line-height: 1.5;
        }

        .brand-name small {
            color: var(--muted);
            font-size: 10px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            font-size: 12px;
            font-weight: 600;
            color: #58677c;
        }

        .nav-links a:hover { color: var(--sky); }

        .login-btn {
            padding: 13px 23px;
            background: var(--navy);
            color: white;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
            transition: .2s;
        }

        .login-btn:hover {
            background: var(--blue);
            transform: translateY(-2px);
        }

        /* HERO */
        .hero {
            background: linear-gradient(115deg, #F7F9FC, #E5EEF8);
            padding: 95px 0;
            overflow: hidden;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            gap: 65px;
            align-items: center;
        }

        .tag {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 30px;
            background: #DCE7F2;
            color: var(--blue);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 23px;
        }

        .hero h1 {
            font-size: clamp(37px, 5vw, 56px);
            line-height: 1.18;
            letter-spacing: -2px;
            color: var(--navy);
            margin-bottom: 22px;
        }

        .hero h1 span { color: var(--sky); }

        .hero p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
            max-width: 510px;
            margin-bottom: 30px;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .secondary-btn {
            padding: 13px 22px;
            border: 1px solid #cbd7e5;
            color: var(--navy);
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
            background: white;
        }

        .hero-visual {
            min-height: 390px;
            border-radius: 22px;
            background: linear-gradient(145deg, #172B4D, #315B91);
            padding: 30px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 25px 60px #172b4d26;
            overflow: hidden;
        }

        .hero-visual::before {
            content: "";
            width: 280px;
            height: 280px;
            border: 1px solid #ffffff25;
            border-radius: 50%;
            position: absolute;
            right: -90px;
            top: -100px;
        }

        .visual-top {
            color: #d5e5f5;
            font-size: 11px;
            letter-spacing: 1px;
            position: relative;
        }

        .visual-main {
            position: relative;
            color: white;
        }

        .visual-symbol {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            border-radius: 17px;
            background: #ffffff18;
            font-size: 30px;
            margin-bottom: 23px;
        }

        .visual-main h2 {
            font-size: 26px;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .visual-main p {
            color: #d1dfed;
            font-size: 11px;
            margin: 0;
        }

        .visual-bottom {
            border-top: 1px solid #ffffff35;
            padding-top: 18px;
            color: #d1dfed;
            font-size: 10px;
            position: relative;
        }

        /* SECTION */
        section { padding: 85px 0; }

        .section-title {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 45px;
        }

        .section-title small {
            color: var(--sky);
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 800;
        }

        .section-title h2 {
            color: var(--navy);
            font-size: 32px;
            margin: 13px 0;
            letter-spacing: -1px;
        }

        .section-title p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        /* ABOUT */
        .about-grid {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 65px;
            align-items: center;
        }

        .about-box {
            min-height: 320px;
            border-radius: 18px;
            background: var(--navy);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
        }

        .about-box .symbol {
            font-size: 45px;
            margin-bottom: 20px;
        }

        .about-box h3 {
            font-size: 23px;
            margin-bottom: 12px;
        }

        .about-box p {
            font-size: 12px;
            color: #d2e0ef;
            line-height: 1.9;
        }

        .about-text small {
            color: var(--sky);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .about-text h2 {
            color: var(--navy);
            font-size: 29px;
            line-height: 1.4;
            margin: 15px 0;
        }

        .about-text p {
            color: var(--muted);
            font-size: 12px;
            line-height: 2;
            margin-bottom: 13px;
        }

        /* FEATURES */
        .features { background: #F6F8FB; }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature {
            padding: 27px;
            background: white;
            border: 1px solid #e8edf4;
            border-radius: 14px;
            transition: .2s;
        }

        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px #172b4d12;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--light);
            color: var(--navy);
            font-size: 21px;
            margin-bottom: 20px;
        }

        .feature h3 {
            color: var(--navy);
            font-size: 14px;
            margin-bottom: 10px;
        }

        .feature p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
        }

        /* FLOW */
        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .step {
            border: 1px solid #e5ebf2;
            border-radius: 13px;
            padding: 23px;
        }

        .step-number {
            font-size: 27px;
            font-weight: 800;
            color: var(--sky);
            margin-bottom: 17px;
        }

        .step h3 {
            color: var(--navy);
            font-size: 13px;
            margin-bottom: 10px;
        }

        .step p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        /* USERS */
        .users { background: #F6F8FB; }

        .user-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .user-card {
            background: white;
            padding: 27px;
            border-radius: 13px;
            text-align: center;
            border: 1px solid #e8edf4;
        }

        .user-card .user-icon {
            font-size: 30px;
            margin-bottom: 14px;
        }

        .user-card h3 {
            color: var(--navy);
            font-size: 14px;
            margin-bottom: 9px;
        }

        .user-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        /* CTA */
        .cta {
            background: var(--navy);
            text-align: center;
            padding: 75px 20px;
        }

        .cta h2 {
            color: white;
            font-size: 30px;
            margin-bottom: 14px;
        }

        .cta p {
            color: #d1dfed;
            font-size: 12px;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        .cta .login-btn {
            background: white;
            color: var(--navy);
        }

        /* FOOTER */
        footer {
            background: #101f38;
            padding: 32px 0;
            color: #c4d2e2;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            align-items: center;
        }

        .footer-inner strong {
            color: white;
            font-size: 13px;
        }

        .footer-inner p {
            font-size: 10px;
            line-height: 1.8;
        }

        @media(max-width: 850px) {
            .hero-grid, .about-grid { grid-template-columns: 1fr; }
            .feature-grid { grid-template-columns: repeat(2, 1fr); }
            .steps { grid-template-columns: repeat(2, 1fr); }
            .nav-links { display: none; }
        }

        @media(max-width: 550px) {
            .hero { padding: 65px 0; }
            .hero h1 { font-size: 38px; }
            section { padding: 65px 0; }
            .feature-grid, .steps, .user-grid { grid-template-columns: 1fr; }
            .section-title h2 { font-size: 26px; }
            .footer-inner { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="container nav-inner">
        <a href="/" class="brand">
            <div class="brand-mark">S2</div>
            <div class="brand-name">
                <strong>SMK NEGERI 2</strong>
                <small>KOTA MOJOKERTO</small>
            </div>
        </a>

        <nav class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#layanan">Layanan</a>
            <a href="#alur">Alur PKL</a>
            <a href="#pengguna">Pengguna</a>
        </nav>

        <a href="{{ route('login') }}" class="login-btn">Login Portal →</a>
    </div>
</header>

<main>

    <section class="hero" id="beranda">
        <div class="container hero-grid">

            <div>
                <div class="tag">PORTAL PRAKTIK KERJA LAPANGAN</div>

                <h1>
                    Membangun Kompetensi,
                    <span>Mempersiapkan Masa Depan.</span>
                </h1>

                <p>
                    Selamat datang di portal PKL SMK Negeri 2 Kota Mojokerto.
                    Platform digital untuk mendukung pengelolaan kegiatan
                    Praktik Kerja Lapangan yang terarah, terintegrasi,
                    dan transparan.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('login') }}" class="login-btn">
                        Masuk ke Portal →
                    </a>

                    <a href="#tentang" class="secondary-btn">
                        Tentang PKL
                    </a>
                </div>
            </div>

            <div class="hero-visual">
                <div class="visual-top">
                    SMK NEGERI 2 KOTA MOJOKERTO
                </div>

                <div class="visual-main">
                    <div class="visual-symbol">▣</div>
                    <h2>PKLConnect</h2>
                    <p>
                        Sistem Informasi Praktik Kerja Lapangan
                        untuk mendukung kegiatan PKL sekolah.
                    </p>
                </div>

                <div class="visual-bottom">
                    Terhubung • Terpantau • Terintegrasi
                </div>
            </div>

        </div>
    </section>

    <section id="tentang">
        <div class="container about-grid">

            <div class="about-box">
                <div class="symbol">⌘</div>
                <h3>PKLConnect</h3>
                <p>
                    Satu platform digital untuk menghubungkan
                    siswa, guru pembimbing, sekolah, dan dunia industri.
                </p>
            </div>

            <div class="about-text">
                <small>TENTANG PORTAL</small>

                <h2>Pengelolaan Praktik Kerja Lapangan dalam Satu Sistem.</h2>

                <p>
                    PKLConnect merupakan sistem informasi yang dirancang
                    untuk membantu proses pelaksanaan Praktik Kerja Lapangan
                    di SMK Negeri 2 Kota Mojokerto.
                </p>

                <p>
                    Mulai dari absensi, pengisian jurnal harian,
                    pengumpulan dokumentasi, verifikasi kegiatan,
                    hingga pengelolaan laporan akhir dapat dilakukan
                    melalui satu platform.
                </p>
            </div>

        </div>
    </section>

    <section class="features" id="layanan">
        <div class="container">

            <div class="section-title">
                <small>LAYANAN DIGITAL</small>
                <h2>Fasilitas Pengelolaan PKL</h2>
                <p>
                    Mendukung setiap tahapan kegiatan PKL
                    melalui layanan digital yang saling terintegrasi.
                </p>
            </div>

            <div class="feature-grid">

                <div class="feature">
                    <div class="feature-icon">◷</div>
                    <h3>Absensi Digital</h3>
                    <p>Pencatatan kehadiran dan kepulangan siswa selama kegiatan PKL.</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">▤</div>
                    <h3>Jurnal Harian</h3>
                    <p>Pencatatan kegiatan harian beserta hasil pekerjaan siswa.</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">▧</div>
                    <h3>Dokumentasi Kegiatan</h3>
                    <p>Pengumpulan dokumentasi sebagai bukti pelaksanaan kegiatan PKL.</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">✓</div>
                    <h3>Verifikasi Jurnal</h3>
                    <p>Pemeriksaan jurnal oleh pembimbing industri dan guru pembimbing.</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">▥</div>
                    <h3>Monitoring PKL</h3>
                    <p>Pemantauan perkembangan dan aktivitas siswa selama PKL.</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">◇</div>
                    <h3>Laporan dan Sertifikat</h3>
                    <p>Pengelolaan laporan akhir dan proses penerbitan sertifikat PKL.</p>
                </div>

            </div>
        </div>
    </section>

    <section id="alur">
        <div class="container">

            <div class="section-title">
                <small>TAHAPAN KEGIATAN</small>
                <h2>Bagaimana Proses PKL Berjalan?</h2>
                <p>
                    Setiap proses dilaksanakan secara bertahap
                    dengan melibatkan pihak yang bertanggung jawab.
                </p>
            </div>

            <div class="steps">
                <div class="step">
                    <div class="step-number">01</div>
                    <h3>Pengisian Jurnal</h3>
                    <p>Siswa mencatat kegiatan harian dan mengirimkan dokumentasi.</p>
                </div>

                <div class="step">
                    <div class="step-number">02</div>
                    <h3>Verifikasi DUDI</h3>
                    <p>Pembimbing industri memeriksa dan memverifikasi jurnal siswa.</p>
                </div>

                <div class="step">
                    <div class="step-number">03</div>
                    <h3>Persetujuan Guru</h3>
                    <p>Guru pembimbing melakukan pemeriksaan dan persetujuan.</p>
                </div>

                <div class="step">
                    <div class="step-number">04</div>
                    <h3>Rekap dan Laporan</h3>
                    <p>Data kegiatan direkap untuk mendukung laporan akhir dan sertifikat.</p>
                </div>
            </div>

        </div>
    </section>

    <section class="users" id="pengguna">
        <div class="container">

            <div class="section-title">
                <small>AKSES PENGGUNA</small>
                <h2>Satu Portal, Berbagai Peran</h2>
                <p>
                    Setiap pengguna memiliki akses sesuai
                    dengan tanggung jawabnya dalam kegiatan PKL.
                </p>
            </div>

            <div class="user-grid">
                <div class="user-card">
                    <div class="user-icon">🎓</div>
                    <h3>Siswa</h3>
                    <p>Mengisi absensi, mengirim jurnal, mengunggah dokumentasi, dan memantau status kegiatan.</p>
                </div>

                <div class="user-card">
                    <div class="user-icon">👨‍🏫</div>
                    <h3>Guru Pembimbing</h3>
                    <p>Memantau siswa, memeriksa jurnal, dan mengelola persetujuan kegiatan.</p>
                </div>

                <div class="user-card">
                    <div class="user-icon">🏢</div>
                    <h3>DUDI</h3>
                    <p>Memverifikasi jurnal dan memberikan evaluasi terhadap kegiatan siswa.</p>
                </div>
            </div>

        </div>
    </section>

    <section class="cta">
        <h2>Selamat Datang di PKLConnect</h2>
        <p>
            SMK Negeri 2 Kota Mojokerto<br>
            Akses portal untuk memulai dan mengelola kegiatan PKL Anda.
        </p>
        <a href="{{ route('login') }}" class="login-btn">
            Masuk ke Sistem →
        </a>
    </section>

</main>

<footer>
    <div class="container footer-inner">
        <div>
            <strong>SMK NEGERI 2 KOTA MOJOKERTO</strong>
            <p>PKLConnect — Sistem Informasi Praktik Kerja Lapangan</p>
        </div>

        <p>© {{ date('Y') }} SMK Negeri 2 Kota Mojokerto.</p>
    </div>
</footer>

</body>
</html>
