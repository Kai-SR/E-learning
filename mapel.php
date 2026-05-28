<?php
require_once 'koneksi.php';

$mapel_list = $conn->query("
    SELECT m.id_mapel, m.nama_mapel, g.nama_guru,
           (SELECT COUNT(*) FROM tugas t WHERE t.id_mapel = m.id_mapel) AS jml_tugas
    FROM mapel m
    LEFT JOIN guru g ON g.id_guru = m.id_guru
    ORDER BY m.nama_mapel ASC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapel — P5R E-Learning</title>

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
            <a href="artikel.php" class="nav-link" onclick="navigateP5R('artikel.php'); return false;">ARTIKEL</a>
            <a href="mapel.php" class="nav-link" style="color:var(--red);">MAPEL</a>
        </div>

        <div class="nav-right-auth">
            <a href="login_guru.php" class="auth-box login-style">TEACHER AREA</a>
            <a href="login_siswa.php" class="auth-box signin-style">SIGN IN</a>
        </div>
    </nav>

    <div class="tugas-wrapper">
        <div class="tugas-header">
            <h1 class="tugas-page-title">SUBJECT AREA</h1>

            <p class="tugas-page-sub">
                Semua mata pelajaran kelas XI RPL 2 — <?= count($mapel_list) ?> bidang studi aktif.
            </p>
        </div>

        <div class="mapel-grid">
            <?php
            $icons = ['📖','💻','🔢','🌐','📊','🏛','🕌','✝','🖥','🗄','⚙'];

            foreach ($mapel_list as $i => $m):
            ?>
                <div class="mapel-card">
                    <div class="mapel-icon">
                        <?= $icons[$i % count($icons)] ?>
                    </div>

                    <div class="mapel-info">
                        <h2 class="mapel-name">
                            <?= strtoupper(htmlspecialchars($m['nama_mapel'])) ?>
                        </h2>

                        <p class="mapel-guru">
                            GURU: <?= strtoupper(htmlspecialchars($m['nama_guru'] ?? '—')) ?>
                        </p>

                        <p class="mapel-count">
                            <span class="mapel-badge">
                                <?= $m['jml_tugas'] ?> MISSION<?= ($m['jml_tugas'] != 1 ? 'S' : '') ?>
                            </span>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="margin-top:28px; padding-bottom:60px;">
            <button onclick="navigateP5R('index.html'); return false;" class="btn-back">
                ◀ RETURN TO HOME
            </button>
        </div>
    </div>

    <div class="p5r-footer-bar">
        <span>SMKN 1 // XI RPL 2 // SUBJECT AREA</span>
        <span>PERSONA 5 ROYAL E-LEARNING SYSTEM</span>
    </div>

    <script src="script.js"></script>
</body>
</html>