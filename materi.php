<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi — P5R E-Learning</title>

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
            <a href="mapel.php" class="nav-link" onclick="navigateP5R('mapel.php'); return false;">MAPEL</a>
        </div>

        <div class="nav-right-auth">
            <a href="login_guru.php" class="auth-box login-style">TEACHER AREA</a>
            <a href="login_siswa.php" class="auth-box signin-style">SIGN IN</a>
        </div>
    </nav>

    <div class="tugas-wrapper">
        <div class="tugas-header">
            <h1 class="tugas-page-title">CLASS MATERIAL</h1>

            <p class="tugas-page-sub">
                Materi pembelajaran XI RPL 2 — akses bahan ajar per mata pelajaran.
            </p>
        </div>

        <div class="coming-soon-box">
            <div class="cs-icon">📚</div>

            <h2 class="cs-title">COMING SOON</h2>

            <p class="cs-sub">
                Sistem materi sedang dalam pengembangan. Guru akan mengupload bahan ajar setelah fitur selesai.
            </p>

            <div class="cs-bar"></div>

            <p class="cs-hint">
                Sementara itu, gunakan MISSION BOARD untuk mengumpulkan tugas.
            </p>

            <button 
                onclick="navigateP5R('login_siswa.php'); return false;" 
                class="btn-phantom-submit"
            >
                ⚡ GO TO MISSION BOARD
            </button>
        </div>

        <div style="margin-top:28px; padding-bottom:60px;">
            <button onclick="navigateP5R('index.html'); return false;" class="btn-back">
                ◀ RETURN TO HOME
            </button>
        </div>
    </div>

    <div class="p5r-footer-bar">
        <span>SMKN 1 // XI RPL 2 // CLASS MATERIAL</span>
        <span>PERSONA 5 ROYAL E-LEARNING SYSTEM</span>
    </div>

    <script src="script.js"></script>
</body>
</html>