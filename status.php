<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['nis']) || $_SESSION['role'] !== 'siswa') {
    header("Location: login_siswa.php"); exit();
}

$nis       = $_SESSION['nis'];
$nama      = $_SESSION['nama_siswa'];

// Statistik siswa ini
$total_tugas  = $conn->query("SELECT COUNT(*) AS n FROM tugas")->fetch_assoc()['n'];
$sudah_kumpul = $conn->prepare("SELECT COUNT(*) AS n FROM pengumpulan WHERE nis_siswa = ?");
$sudah_kumpul->bind_param("s", $nis);
$sudah_kumpul->execute();
$sudah = $sudah_kumpul->get_result()->fetch_assoc()['n'];

$tepat = $conn->prepare("SELECT COUNT(*) AS n FROM pengumpulan WHERE nis_siswa = ? AND status_kumpul = 'Tepat Waktu'");
$tepat->bind_param("s", $nis);
$tepat->execute();
$jml_tepat = $tepat->get_result()->fetch_assoc()['n'];

$belum   = $total_tugas - $sudah;
$persen  = $total_tugas > 0 ? round(($sudah / $total_tugas) * 100) : 0;

// Ambil riwayat pengumpulan
$riwayat = $conn->prepare("
    SELECT t.judul_tugas, m.nama_mapel, p.waktu_kumpul, p.status_kumpul
    FROM pengumpulan p
    JOIN tugas t ON t.id_tugas = p.id_tugas
    JOIN mapel m ON m.id_mapel = t.id_mapel
    WHERE p.nis_siswa = ?
    ORDER BY p.waktu_kumpul DESC
");
$riwayat->bind_param("s", $nis);
$riwayat->execute();
$riwayat_list = $riwayat->get_result()->fetch_all(MYSQLI_ASSOC);

// Rank berdasarkan jumlah pengumpulan tepat waktu
$rank_query = $conn->query("
    SELECT nis_siswa, COUNT(*) AS jml
    FROM pengumpulan WHERE status_kumpul = 'Tepat Waktu'
    GROUP BY nis_siswa ORDER BY jml DESC
");
$rank_pos = 1;
while ($r = $rank_query->fetch_assoc()) {
    if ($r['nis_siswa'] === $nis) break;
    $rank_pos++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Phantom — P5R E-Learning</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow+Condensed:wght@400;700;900&display=swa…
</head>
<body>
    <div class="p5r-transition-overlay" id="transition-curtain"></div>
    <div class="p5r-animated-bg"><div class="halftone-layer"></div><div class="graphic-lines-layer"></div></div>

    <nav class="p5r-navbar">
        <div class="nav-left-bar">
            <a href="index.html" class="nav-link" onclick="navigateP5R('index.html'); return false;">HOME</a>
            <a href="tugas.php"  class="nav-link" onclick="navigateP5R('tugas.php'); return false;">MISSIONS</a>
            <a href="status.php" class="nav-link" style="color:var(--red);">STATUS</a>
            <a href="rank.php"   class="nav-link" onclick="navigateP5R('rank.php'); return false;">RANK</a>
        </div>
        <div class="nav-right-auth">
            <span class="auth-box login-style" style="cursor:default; font-size:0.82rem;">👤 <?= strtoupper(htmlspecialc…
            <a href="logout.php" class="auth-box signin-style">LOGOUT</a>
        </div>
    </nav>

    <div class="tugas-wrapper">
        <div class="tugas-header">
            <h1 class="tugas-page-title">PHANTOM STATUS</h1>
            <p class="tugas-page-sub">Statistik dan riwayat operasi kamu, Phantom Thief.</p>
        </div>

        <!-- Kartu Identitas -->
        <div class="status-card-identity">
            <div class="status-avatar">👤</div>
            <div class="status-identity-info">
                <h2 class="status-name"><?= strtoupper(htmlspecialchars($nama)) ?></h2>
                <p class="status-nis">NIS: <?= htmlspecialchars($nis) ?> // XI RPL 2</p>
                <p class="status-rank-badge">RANK #<?= $rank_pos ?> — PHANTOM THIEF</p>
            </div>
            <div class="status-persen-wrap">
                <div class="persen-ring" style="--pct:<?= $persen ?>">
                    <span class="persen-num"><?= $persen ?>%</span>
                </div>
                <p class="persen-label">COMPLETION</p>
            </div>
        </div>

        <!-- Stat Boxes -->
        <div class="guru-stats" style="margin: 28px 0;">
            <div class="stat-card stat-red">
                <span class="stat-num"><?= $sudah ?></span>
                <span class="stat-label">SUDAH KUMPUL</span>
            </div>
            <div class="stat-card stat-dark">
                <span class="stat-num"><?= $belum ?></span>
                <span class="stat-label">BELUM KUMPUL</span>
            </div>
            <div class="stat-card stat-gold">
                <span class="stat-num"><?= $jml_tepat ?></span>
                <span class="stat-label">TEPAT WAKTU</span>
            </div>
            <div class="stat-card" style="background:#110000; border-color:var(--red); box-shadow:5px 5px 0 rgba(220,0,0…
                <span class="stat-num" style="color:var(--red);"><?= $sudah - $jml_tepat ?></span>
                <span class="stat-label">TERLAMBAT</span>
            </div>
        </div>

        <!-- Riwayat -->
        <div class="tugas-header" style="margin-top:10px;">
            <h2 class="tugas-page-title" style="font-size:2rem;">MISSION HISTORY</h2>
        </div>

        <?php if (empty($riwayat_list)): ?>
        <div class="tugas-empty">
            <p style="font-family:'Bebas Neue',sans-serif; font-size:1.8rem; color:#333; letter-spacing:3px;">NO HISTORY…
        </div>
        <?php else: ?>
        <div class="rekap-table-wrapper">
            <table class="rekap-table">
                <thead>
                    <tr>
                        <th>MATA PELAJARAN</th>
                        <th>JUDUL TUGAS</th>
                        <th>WAKTU KUMPUL</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($riwayat_list as $r): ?>
                    <tr class="<?= $r['status_kumpul'] === 'Tepat Waktu' ? 'row-tepat' : 'row-lambat' ?>">
                        <td><span class="tugas-mapel-badge"><?= strtoupper(htmlspecialchars($r['nama_mapel'])) ?></span>…
                        <td><?= htmlspecialchars($r['judul_tugas']) ?></td>
                        <td style="font-size:0.85rem; color:rgba(255,255,255,0.5);"><?= date('d/m/Y H:i', strtotime($r['…
                        <td><span class="rekap-badge <?= $r['status_kumpul'] === 'Tepat Waktu' ? 'badge-done' : 'badge-l…
                            <?= $r['status_kumpul'] === 'Tepat Waktu' ? '✓ TEPAT WAKTU' : '⚠ TERLAMBAT' ?>
                        </span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <div style="margin-top:28px; padding-bottom:60px;">
            <button onclick="navigateP5R('tugas.php'); return false;" class="btn-back">◀ BACK TO MISSIONS</button>
        </div>
    </div>

    <div class="p5r-footer-bar">
        <span>SMKN 1 // XI RPL 2 // PHANTOM STATUS</span>
        <span>PERSONA 5 ROYAL E-LEARNING SYSTEM</span>
    </div>
    <script src="script.js"></script>
</body>
</html>