<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['nis']) || $_SESSION['role'] !== 'siswa') {
    header("Location: login_siswa.php");
    exit();
}

$nis_aktif = $_SESSION['nis'];

$result = $conn->query("
    SELECT s.nis, s.nama,
           SUM(CASE WHEN p.status_kumpul = 'Tepat Waktu' THEN 1 ELSE 0 END) AS tepat,
           SUM(CASE WHEN p.status_kumpul = 'Terlambat' THEN 1 ELSE 0 END) AS lambat,
           COUNT(p.id_pengumpulan) AS total
    FROM siswa_xi_rpl2 s
    LEFT JOIN pengumpulan p ON p.nis_siswa = s.nis
    GROUP BY s.nis, s.nama
    ORDER BY tepat DESC, total DESC, s.nama ASC
");

$ranking = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confidant Rank — P5R E-Learning</title>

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
            <a href="tugas.php" class="nav-link" onclick="navigateP5R('tugas.php'); return false;">MISSIONS</a>
            <a href="status.php" class="nav-link" onclick="navigateP5R('status.php'); return false;">STATUS</a>
            <a href="rank.php" class="nav-link" style="color:var(--red);">RANK</a>
        </div>

        <div class="nav-right-auth">
            <span class="auth-box login-style" style="cursor:default; font-size:0.82rem;">
                👤 <?= strtoupper(htmlspecialchars($nis_aktif)) ?>
            </span>
            <a href="logout.php" class="auth-box signin-style">LOGOUT</a>
        </div>
    </nav>

    <div class="tugas-wrapper">
        <div class="tugas-header">
            <h1 class="tugas-page-title">CONFIDANT RANK</h1>
            <p class="tugas-page-sub">Leaderboard Phantom Thieves — berdasarkan ketepatan pengumpulan.</p>
        </div>

        <div class="rekap-table-wrapper">
            <table class="rekap-table">
                <thead>
                    <tr>
                        <th>RANK</th>
                        <th>NAMA OPERATIVE</th>
                        <th>NIS</th>
                        <th>TEPAT WAKTU</th>
                        <th>TERLAMBAT</th>
                        <th>TOTAL</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($ranking as $i => $r):
                        $pos = $i + 1;
                        $self = ($r['nis'] === $nis_aktif);

                        if ($pos === 1) $medal = '🥇';
                        elseif ($pos === 2) $medal = '🥈';
                        elseif ($pos === 3) $medal = '🥉';
                        else $medal = '#' . $pos;
                    ?>
                    <tr class="<?= $self ? 'row-self' : '' ?>" style="<?= $self ? 'outline:2px solid var(--red);' : '' ?>">

                        <td>
                            <span style="font-family:'Bebas Neue',sans-serif; font-size:1.4rem;">
                                <?= $medal ?>
                            </span>
                        </td>

                        <td style="font-family:'Bebas Neue',sans-serif; letter-spacing:1px; <?= $self ? 'color:var(--red);' : '' ?>">
                            <?= strtoupper(htmlspecialchars($r['nama'])) ?>
                            <?= $self ? ' ← YOU' : '' ?>
                        </td>

                        <td style="color:rgba(255,255,255,0.45); font-size:0.85rem;">
                            <?= htmlspecialchars($r['nis']) ?>
                        </td>

                        <td>
                            <span style="color:#2a8a2a; font-family:'Bebas Neue',sans-serif; font-size:1.2rem;">
                                <?= $r['tepat'] ?>
                            </span>
                        </td>

                        <td>
                            <span style="color:<?= $r['lambat'] > 0 ? 'var(--red)' : 'rgba(255,255,255,0.3)' ?>; font-family:'Bebas Neue',sans-serif; font-size:1.2rem;">
                                <?= $r['lambat'] ?>
                            </span>
                        </td>

                        <td style="font-family:'Bebas Neue',sans-serif; font-size:1.2rem;">
                            <?= $r['total'] ?>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top:28px; padding-bottom:60px;">
            <button onclick="navigateP5R('tugas.php'); return false;" class="btn-back">
                ◀ BACK TO MISSIONS
            </button>
        </div>
    </div>

    <div class="p5r-footer-bar">
        <span>SMKN 1 // XI RPL 2 // CONFIDANT RANK</span>
        <span>PERSONA 5 ROYAL E-LEARNING SYSTEM</span>
    </div>

    <script src="script.js"></script>
</body>
</html>