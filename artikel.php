<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel — P5R E-Learning</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow+Condensed:wght@400;700;900&display=swap" rel="stylesheet">
</head>

<body>
    <div class="p5r-transition-overlay" id="transition-curtain"></div>

    <div class="p5r-animated-bg">
        <div class="halftone-layer"></div>
        <div class="graphic-lines-layer"></div>
    </div>

    <nav class="p5r-navbar">
        <div class="nav-left-bar">
            <a href="index.html" class="nav-link" onclick="navigateP5R('index.html'); return false;">HOME</a>
            <a href="kalender.php" class="nav-link" onclick="navigateP5R('kalender.php'); return false;">CALENDAR</a>
            <a href="artikel.php" class="nav-link" style="color:var(--red);">ARTIKEL</a>
            <a href="mapel.php" class="nav-link" onclick="navigateP5R('mapel.php'); return false;">MAPEL</a>
        </div>

        <div class="nav-right-auth">
            <a href="login_guru.php" class="auth-box login-style">TEACHER AREA</a>
            <a href="login_siswa.php" class="auth-box signin-style">SIGN IN</a>
        </div>
    </nav>

    <div class="tugas-wrapper">
        <div class="tugas-header">
            <h1 class="tugas-page-title">INTEL BOARD</h1>
            <p class="tugas-page-sub">Pengumuman, info penting, dan berita dari Phantom Thieves HQ.</p>
        </div>

        <div class="artikel-grid">

            <div class="artikel-card featured">
                <span class="artikel-tag">📌 PENGUMUMAN UTAMA</span>
                <h2 class="artikel-title">Selamat Datang di P5R E-Learning XI RPL 2</h2>
                <p class="artikel-body">
                    Platform pembelajaran online ini dirancang khusus untuk kelas XI RPL 2. Semua tugas dan informasi akan diumumkan di sini.
                </p>
                <span class="artikel-date">18 MEI 2026</span>
            </div>

            <div class="artikel-card">
                <span class="artikel-tag">📋 INFO TUGAS</span>
                <h2 class="artikel-title">Cara Upload Tugas yang Benar</h2>
                <p class="artikel-body">
                    Login → klik TUGAS / MISSION → pilih tugas yang aktif → klik EXECUTE MISSION → upload file.
                </p>
                <span class="artikel-date">18 MEI 2026</span>
            </div>

            <div class="artikel-card">
                <span class="artikel-tag">⚠ PERHATIAN</span>
                <h2 class="artikel-title">Status Pengumpulan: Tepat Waktu vs Terlambat</h2>
                <p class="artikel-body">
                    Sistem otomatis mencatat waktu upload. Jika lewat deadline, status akan berubah menjadi terlambat.
                </p>
                <span class="artikel-date">18 MEI 2026</span>
            </div>

            <div class="artikel-card">
                <span class="artikel-tag">🎓 AKADEMIK</span>
                <h2 class="artikel-title">Format File yang Diterima</h2>
                <p class="artikel-body">
                    Sistem hanya menerima berkas dalam format <strong>.PDF</strong> atau <strong>.DOCX</strong>.
                </p>
                <span class="artikel-date">18 MEI 2026</span>
            </div>

            <div class="artikel-card">
                <span class="artikel-tag">💡 TIPS</span>
                <h2 class="artikel-title">Cek Deadline Secara Rutin</h2>
                <p class="artikel-body">
                    Gunakan halaman CALENDAR untuk melihat semua deadline yang aktif.
                </p>
                <span class="artikel-date">18 MEI 2026</span>
            </div>

            <div class="artikel-card">
                <span class="artikel-tag">🔧 TEKNIS</span>
                <h2 class="artikel-title">Masalah Login? Hubungi Guru</h2>
                <p class="artikel-body">
                    Jika NIS atau password tidak bisa digunakan, hubungi guru pengampu.
                </p>
                <span class="artikel-date">18 MEI 2026</span>
            </div>

        </div>

        <div style="margin-top:28px; padding-bottom:60px;">
            <button onclick="navigateP5R('index.html'); return false;" class="btn-back">
                ◀ RETURN TO HOME
            </button>
        </div>
    </div>

    <div class="p5r-footer-bar">
        <span>SMKN 1 // XI RPL 2 // INTEL BOARD</span>
        <span>PERSONA 5 ROYAL E-LEARNING SYSTEM</span>
    </div>

    <script src="script.js"></script>
</body>
</html>