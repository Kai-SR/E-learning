<?php

/* =========================================================
   REKAP PENGUMPULAN
   PERSONA 5 ROYAL E-LEARNING
========================================================= */

session_start();

require_once 'koneksi.php';


/* =========================================================
   PROTEKSI LOGIN GURU
========================================================= */
if (
    !isset($_SESSION['id_guru']) ||
    $_SESSION['role'] !== 'guru'
) {

    header("Location: login_guru.php");
    exit();
}


/* =========================================================
   DATA SESSION
========================================================= */
$nama_guru = $_SESSION['nama_guru'];


/* =========================================================
   AMBIL ID TUGAS
========================================================= */
$id_tugas = isset($_GET['id_tugas'])
    ? intval($_GET['id_tugas'])
    : 0;


/* =========================================================
   DEFAULT
========================================================= */
$detail = null;

$rekap = [];


/* =========================================================
   AMBIL DETAIL TUGAS
========================================================= */
if ($id_tugas > 0) {

    $stmt = $conn->prepare("
        SELECT
            t.judul_tugas,
            t.deadline,
            t.deskripsi,
            m.nama_mapel

        FROM tugas t

        JOIN mapel m
            ON t.id_mapel = m.id_mapel

        WHERE t.id_tugas = ?
    ");


    $stmt->bind_param(
        "i",
        $id_tugas
    );

    $stmt->execute();

    $detail = $stmt
        ->get_result()
        ->fetch_assoc();


    /* =====================================================
       AMBIL DATA PENGUMPULAN
    ===================================================== */
    $stmt2 = $conn->prepare("
        SELECT
            s.nis,
            s.nama,
            p.file_tugas,
            p.waktu_kumpul,
            p.status_kumpul

        FROM siswa_xi_rpl2 s

        LEFT JOIN pengumpulan p
            ON p.nis_siswa = s.nis
            AND p.id_tugas = ?

        ORDER BY s.nis ASC
    ");


    $stmt2->bind_param(
        "i",
        $id_tugas
    );

    $stmt2->execute();

    $rekap = $stmt2
        ->get_result()
        ->fetch_all(MYSQLI_ASSOC);
}


/* =========================================================
   STATISTIK REKAP
========================================================= */
$sudah = count(
    array_filter(
        $rekap,
        fn($r) => $r['file_tugas'] !== null
    )
);

$belum = count(
    array_filter(
        $rekap,
        fn($r) => $r['file_tugas'] === null
    )
);

$tepat = count(
    array_filter(
        $rekap,
        fn($r) =>
            $r['status_kumpul']
            === 'Tepat Waktu'
    )
);

$lambat = count(
    array_filter(
        $rekap,
        fn($r) =>
            $r['status_kumpul']
            === 'Terlambat'
    )
);

?>


<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Rekap Pengumpulan — P5R E-Learning
    </title>


    <!-- CSS -->
    <link rel="stylesheet" href="style.css">


    <!-- GOOGLE FONT -->
    <link
        href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow+Condensed:wght@400;700;900&display=swap"
        rel="stylesheet"
    >

</head>


<body>

    <!-- =====================================================
         BACKGROUND
    ====================================================== -->
    <div
        class="p5r-transition-overlay"
        id="transition-curtain"
    ></div>

    <div class="p5r-animated-bg">

        <div class="halftone-layer"></div>

        <div class="graphic-lines-layer"></div>

    </div>


    <!-- =====================================================
         NAVBAR
    ====================================================== -->
    <nav class="p5r-navbar">

        <div class="nav-left-bar">

            <a
                href="dashboard_guru.php"
                class="nav-link"

                onclick="
                    navigateP5R(
                        'dashboard_guru.php'
                    );

                    return false;
                "
            >
                ← DASHBOARD
            </a>

        </div>


        <div class="nav-right-auth">

            <span
                class="auth-box login-style"

                style="
                    cursor:default;
                    font-size:0.82rem;
                "
            >

                🎓
                <?= htmlspecialchars(
                    strtoupper($nama_guru)
                ) ?>

            </span>


            <a
                href="logout.php"
                class="auth-box signin-style"
            >
                LOGOUT
            </a>

        </div>

    </nav>


    <!-- =====================================================
         WRAPPER
    ====================================================== -->
    <main class="guru-wrapper">

        <?php if ($detail): ?>


        <!-- =================================================
             HEADER
        ================================================== -->
        <section class="rekap-header">

            <span
                class="tugas-mapel-badge"

                style="
                    margin-bottom:10px;
                    display:inline-block;
                "
            >

                <?= strtoupper(
                    htmlspecialchars(
                        $detail['nama_mapel']
                    )
                ) ?>

            </span>


            <h1 class="tugas-page-title">

                <?= htmlspecialchars(
                    $detail['judul_tugas']
                ) ?>

            </h1>


            <p class="tugas-page-sub">

                Deadline:

                <?= date(
                    'd M Y — H:i',
                    strtotime($detail['deadline'])
                ) ?>

            </p>

        </section>


        <!-- =================================================
             STATISTIK
        ================================================== -->
        <section
            class="guru-stats"
            style="margin-bottom:28px;"
        >

            <!-- SUDAH -->
            <div class="stat-card stat-red">

                <span class="stat-num">
                    <?= $sudah ?>
                </span>

                <span class="stat-label">
                    SUDAH KUMPUL
                </span>

            </div>


            <!-- BELUM -->
            <div class="stat-card stat-dark">

                <span class="stat-num">
                    <?= $belum ?>
                </span>

                <span class="stat-label">
                    BELUM KUMPUL
                </span>

            </div>


            <!-- TEPAT -->
            <div
                class="stat-card"

                style="
                    background:#100f00;
                    border-color:var(--gold);
                "
            >

                <span
                    class="stat-num"
                    style="color:var(--gold);"
                >
                    <?= $tepat ?>
                </span>

                <span class="stat-label">
                    TEPAT WAKTU
                </span>

            </div>


            <!-- TERLAMBAT -->
            <div
                class="stat-card"

                style="
                    background:#110000;
                    border-color:var(--red);
                "
            >

                <span
                    class="stat-num"
                    style="color:var(--red);"
                >
                    <?= $lambat ?>
                </span>

                <span class="stat-label">
                    TERLAMBAT
                </span>

            </div>

        </section>


        <!-- =================================================
             TABLE
        ================================================== -->
        <section class="rekap-table-wrapper">

            <table class="rekap-table">

                <thead>

                    <tr>

                        <th>NIS</th>

                        <th>NAMA SISWA</th>

                        <th>STATUS</th>

                        <th>WAKTU KUMPUL</th>

                        <th>FILE</th>

                    </tr>

                </thead>


                <tbody>

                    <?php foreach ($rekap as $r): ?>

                    <tr
                        class="
                            <?= $r['file_tugas']
                                ? (
                                    $r['status_kumpul']
                                    === 'Tepat Waktu'

                                    ? 'row-tepat'
                                    : 'row-lambat'
                                )
                                : ''
                            ?>
                        "
                    >

                        <!-- NIS -->
                        <td>

                            <?= htmlspecialchars(
                                $r['nis']
                            ) ?>

                        </td>


                        <!-- NAMA -->
                        <td>

                            <?= htmlspecialchars(
                                strtoupper(
                                    $r['nama']
                                )
                            ) ?>

                        </td>


                        <!-- STATUS -->
                        <td>

                            <?php if ($r['file_tugas']): ?>

                                <span
                                    class="
                                        rekap-badge

                                        <?= $r['status_kumpul']
                                            === 'Tepat Waktu'

                                            ? 'badge-done'
                                            : 'badge-late'
                                        ?>
                                    "
                                >

                                    <?= $r['status_kumpul']
                                        === 'Tepat Waktu'

                                        ? '✓ TEPAT WAKTU'
                                        : '⚠ TERLAMBAT'
                                    ?>

                                </span>

                            <?php else: ?>

                                <span
                                    class="
                                        rekap-badge
                                        badge-late
                                    "
                                >
                                    ✕ BELUM KUMPUL
                                </span>

                            <?php endif; ?>

                        </td>


                        <!-- WAKTU -->
                        <td
                            style="
                                font-size:0.85rem;
                                color:rgba(255,255,255,0.5);
                            "
                        >

                            <?= $r['waktu_kumpul']
                                ? date(
                                    'd/m/Y H:i',
                                    strtotime(
                                        $r['waktu_kumpul']
                                    )
                                )
                                : '—'
                            ?>

                        </td>


                        <!-- FILE -->
                        <td>

                            <?php if ($r['file_tugas']): ?>

                                <a
                                    href="
                                        uploads/
                                        <?= htmlspecialchars(
                                            $r['file_tugas']
                                        ) ?>
                                    "

                                    target="_blank"

                                    class="rekap-link"
                                >

                                    📄 UNDUH

                                </a>

                            <?php else: ?>

                                <span
                                    style="color:#2a2a2a;"
                                >
                                    —
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </section>


        <?php else: ?>


        <!-- =================================================
             EMPTY
        ================================================== -->
        <section class="tugas-header">

            <h1 class="tugas-page-title">
                REKAP PENGUMPULAN
            </h1>

            <p class="tugas-page-sub">
                Pilih tugas dari dashboard.
            </p>

        </section>

        <?php endif; ?>


        <!-- =================================================
             BACK BUTTON
        ================================================== -->
        <div
            style="
                margin-top:28px;
                padding-bottom:60px;
            "
        >

            <button
                onclick="
                    navigateP5R(
                        'dashboard_guru.php'
                    );

                    return false;
                "

                class="btn-back"
            >
                ◀ KEMBALI KE DASHBOARD
            </button>

        </div>

    </main>


    <!-- =====================================================
         FOOTER
    ====================================================== -->
    <footer class="p5r-footer-bar">

        <span>
            SMKN 1 // XI RPL 2 // REKAP
        </span>

        <span>
            PERSONA 5 ROYAL E-LEARNING SYSTEM
        </span>

    </footer>


    <!-- JAVASCRIPT -->
    <script src="script.js"></script>

</body>
</html>