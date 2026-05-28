<?php

/* =========================================================
   DASHBOARD GURU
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
   DATA MATA PELAJARAN
========================================================= */
$query_mapel = $conn->query("
    SELECT *
    FROM mapel
    ORDER BY nama_mapel ASC
");


/* =========================================================
   STATISTIK DASHBOARD
========================================================= */
$total_siswa = $conn
    ->query("
        SELECT COUNT(*) AS n
        FROM siswa_xi_rpl2
    ")
    ->fetch_assoc()['n'];


$total_tugas = $conn
    ->query("
        SELECT COUNT(*) AS n
        FROM tugas
    ")
    ->fetch_assoc()['n'];


$total_kumpul = $conn
    ->query("
        SELECT COUNT(*) AS n
        FROM pengumpulan
    ")
    ->fetch_assoc()['n'];


/* =========================================================
   DAFTAR TUGAS
========================================================= */
$list_tugas = $conn->query("
    SELECT
        t.id_tugas,
        t.judul_tugas,
        t.deadline,
        m.nama_mapel,

        (
            SELECT COUNT(*)
            FROM pengumpulan p
            WHERE p.id_tugas = t.id_tugas
        ) AS jml_kumpul

    FROM tugas t

    JOIN mapel m
        ON t.id_mapel = m.id_mapel

    ORDER BY t.deadline DESC
");


$daftar_tugas = $list_tugas
    ->fetch_all(MYSQLI_ASSOC);

?>


<!DOCTYPE html>
<html lang=\"id\">

<head>

    <meta charset=\"UTF-8\">

    <meta
        name=\"viewport\"
        content=\"width=device-width, initial-scale=1.0\"
    >

    <title>
        Teacher Hideout — P5R E-Learning
    </title>


    <!-- CSS -->
    <link rel=\"stylesheet\" href=\"style.css\">


    <!-- GOOGLE FONT -->
    <link
        href=\"https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow+Condensed:wght@400;700;900&display=swap\"
        rel=\"stylesheet\"
    >

</head>


<body>

    <!-- =====================================================
         TRANSITION + BACKGROUND
    ====================================================== -->
    <div
        class=\"p5r-transition-overlay\"
        id=\"transition-curtain\"
    ></div>

    <div class=\"p5r-animated-bg\">

        <div class=\"halftone-layer\"></div>

        <div class=\"graphic-lines-layer\"></div>

    </div>


    <!-- =====================================================
         NAVBAR
    ====================================================== -->
    <nav class=\"p5r-navbar\">

        <div class=\"nav-left-bar\">

            <a
                href=\"index.html\"
                class=\"nav-link\"
                onclick=\"navigateP5R('index.html'); return false;\"
            >
                HOME
            </a>

            <a
                href=\"#section-misi\"
                class=\"nav-link\"
            >
                DAFTAR MISI
            </a>

            <a
                href=\"rekap_pengumpulan.php\"
                class=\"nav-link\"
            >
                PENGUMPULAN
            </a>

        </div>


        <div class=\"nav-right-auth\">

            <span
                class=\"auth-box login-style\"
                style=\"
                    cursor:default;
                    font-size:0.82rem;
                \"
            >

                🎓 <?= htmlspecialchars(
                    strtoupper($nama_guru)
                ) ?>

            </span>


            <a
                href=\"logout.php\"
                class=\"auth-box signin-style\"
            >
                LOGOUT
            </a>

        </div>

    </nav>


    <!-- =====================================================
         POPUP SUCCESS
    ====================================================== -->
    <div
        class=\"p5r-alert-screen layer-success\"
        id=\"popup-success\"
        style=\"display:none;\"
    >

        <div class=\"card-calling animated-pop\">

            <h1 class=\"font-phantom text-white\">
                MISSION DISPATCHED
            </h1>

            <p class=\"sub-phantom\">
                TUGAS BERHASIL DISEBARKAN
            </p>

            <button
                class=\"btn-close-p5r\"
                onclick=\"closeP5RAlert('popup-success')\"
            >
                OK
            </button>

        </div>

    </div>


    <!-- =====================================================
         POPUP FAILED
    ====================================================== -->
    <div
        class=\"p5r-alert-screen layer-failed\"
        id=\"popup-failed\"
        style=\"display:none;\"
    >

        <div class=\"card-failed-calling animated-shake\">

            <h1 class=\"font-phantom text-red\">
                INFILTRATION FAILED
            </h1>

            <p class=\"sub-phantom\">
                TARGET MAPEL TIDAK VALID
            </p>

            <button
                class=\"btn-close-p5r-dark\"
                onclick=\"closeP5RAlert('popup-failed')\"
            >
                RE-PLAN
            </button>

        </div>

    </div>


    <!-- =====================================================
         WRAPPER
    ====================================================== -->
    <main class=\"guru-wrapper\">


        <!-- =================================================
             STATISTIK
        ================================================== -->
        <section class=\"guru-stats\">

            <div class=\"stat-card stat-red\">

                <span class=\"stat-num\">
                    <?= $total_siswa ?>
                </span>

                <span class=\"stat-label\">
                    PHANTOM THIEVES
                </span>

            </div>


            <div class=\"stat-card stat-dark\">

                <span class=\"stat-num\">
                    <?= $total_tugas ?>
                </span>

                <span class=\"stat-label\">
                    TOTAL MISSIONS
                </span>

            </div>


            <div class=\"stat-card stat-gold\">

                <span class=\"stat-num\">
                    <?= $total_kumpul ?>
                </span>

                <span class=\"stat-label\">
                    SUBMISSIONS
                </span>

            </div>

        </section>


        <!-- =================================================
             FORM BUAT TUGAS
        ================================================== -->
        <section class=\"guru-form-wrap\">

            <span class=\"title-skew\">
                CREATE NEW MISSION
            </span>


            <form
                action=\"proses_input_tugas.php\"
                method=\"POST\"
            >

                <!-- MAPEL -->
                <div class=\"form-group-p5r\">

                    <label>
                        PILIH TARGET MAPEL:
                    </label>

                    <select
                        name=\"id_mapel\"
                        required
                        class=\"select-phantom\"
                        style=\"transform:none;\"
                    >

                        <option value=\"\">
                            -- SELECT TARGET MAPEL --
                        </option>


                        <?php while (
                            $row = $query_mapel->fetch_assoc()
                        ): ?>

                            <option
                                value=\"<?= $row['id_mapel'] ?>\"
                            >

                                <?= strtoupper(
                                    htmlspecialchars(
                                        $row['nama_mapel']
                                    )
                                ) ?>

                            </option>

                        <?php endwhile; ?>


                        <!-- TEST ERROR -->
                        <option value=\"999\">
                            MATA PELAJARAN ILEGAL
                        </option>

                    </select>

                </div>


                <!-- JUDUL -->
                <div class=\"form-group-p5r\">

                    <label>
                        JUDUL MISSION:
                    </label>

                    <input
                        type=\"text\"
                        name=\"judul_tugas\"
                        required
                        class=\"input-phantom\"
                        style=\"transform:none;\"

                        placeholder=\"
                            Contoh:
                            Mission — Aljabar
                        \"
                    >

                </div>


                <!-- DESKRIPSI -->
                <div class=\"form-group-p5r\">

                    <label>
                        DESKRIPSI OPERASI:
                    </label>

                    <textarea
                        name=\"deskripsi\"
                        required
                        rows=\"4\"
                        class=\"input-phantom\"

                        style=\"transform:none;\"

                        placeholder=\"
                            Detail tugas...
                        \"
                    ></textarea>

                </div>


                <!-- DEADLINE -->
                <div class=\"form-group-p5r\">

                    <label>
                        DEADLINE:
                    </label>

                    <input
                        type=\"datetime-local\"
                        name=\"deadline\"
                        required
                        class=\"input-phantom\"
                        style=\"transform:none;\"
                    >

                </div>


                <!-- BUTTON -->
                <button
                    type=\"submit\"
                    name=\"submit_tugas_guru\"
                    class=\"btn-phantom-submit\"
                    style=\"transform:none;\"
                >
                    📡 DISTRIBUTE MISSION
                </button>

            </form>

        </section>


        <!-- =================================================
             DAFTAR TUGAS
        ================================================== -->
        <section id=\"section-misi\">

            <div class=\"tugas-header\">

                <h1 class=\"tugas-page-title\">
                    ACTIVE MISSION LIST
                </h1>

                <p class=\"tugas-page-sub\">
                    Semua misi yang sudah dibuat.
                </p>

            </div>


            <!-- EMPTY -->
            <?php if (empty($daftar_tugas)): ?>

                <div class=\"tugas-empty\">

                    <p
                        style=\"
                            font-family:'Bebas Neue',sans-serif;
                            font-size:1.8rem;
                            letter-spacing:3px;
                        \"
                    >
                        NO MISSIONS FOUND
                    </p>

                </div>

            <?php else: ?>


            <!-- GRID -->
            <div class=\"tugas-grid\">

                <?php foreach ($daftar_tugas as $t):

                    $is_expired =
                        time() >
                        strtotime($t['deadline']);

                ?>

                <div
                    class=\"
                        tugas-card
                        <?= $is_expired
                            ? 'card-expired'
                            : 'card-active'
                        ?>
                    \"
                >

                    <!-- TOP -->
                    <div class=\"tugas-card-top\">

                        <span class=\"tugas-mapel-badge\">

                            <?= strtoupper(
                                htmlspecialchars(
                                    $t['nama_mapel']
                                )
                            ) ?>

                        </span>


                        <span
                            class=\"
                                tugas-status-badge

                                <?= $is_expired
                                    ? 'badge-late'
                                    : 'badge-open'
                                ?>
                            \"
                        >

                            <?= $is_expired
                                ? '✕ CLOSED'
                                : '● OPEN'
                            ?>

                        </span>

                    </div>


                    <!-- TITLE -->
                    <h2 class=\"tugas-title\">

                        <?= htmlspecialchars(
                            $t['judul_tugas']
                        ) ?>

                    </h2>


                    <!-- DEADLINE -->
                    <div class=\"tugas-deadline\">

                        <span class=\"deadline-label\">
                            DEADLINE:
                        </span>

                        <span
                            class=\"
                                deadline-val
                                <?= $is_expired
                                    ? 'text-red'
                                    : ''
                                ?>
                            \"
                        >

                            <?= date(
                                'd M Y — H:i',
                                strtotime($t['deadline'])
                            ) ?>

                        </span>

                    </div>


                    <!-- JUMLAH -->
                    <div class=\"tugas-timer\">

                        📥
                        <?= $t['jml_kumpul'] ?>
                        /
                        <?= $total_siswa ?>

                        SISWA MENGUMPULKAN

                    </div>


                    <!-- BUTTON -->
                    <a
                        href=\"
                            rekap_pengumpulan.php
                            ?id_tugas=<?= $t['id_tugas'] ?>
                        \"

                        class=\"btn-upload-tugas\"

                        style=\"text-decoration:none;\"
                    >

                        📋 LIHAT PENGUMPULAN

                    </a>

                </div>

                <?php endforeach; ?>

            </div>

            <?php endif; ?>

        </section>


        <!-- BACK -->
        <div
            style=\"
                margin-top:28px;
                padding-bottom:60px;
            \"
        >

            <button
                onclick=\"
                    navigateP5R('index.html');
                    return false;
                \"

                class=\"btn-back\"
            >
                ◀ RETURN TO HOME
            </button>

        </div>

    </main>


    <!-- =====================================================
         FOOTER
    ====================================================== -->
    <footer class=\"p5r-footer-bar\">

        <span>
            SMKN 1 // XI RPL 2 // TEACHER HIDEOUT
        </span>

        <span>
            PERSONA 5 ROYAL E-LEARNING SYSTEM
        </span>

    </footer>


    <!-- JAVASCRIPT -->
    <script src=\"script.js\"></script>

</body>
</html>