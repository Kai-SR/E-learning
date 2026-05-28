<?php
session_start();
require_once 'koneksi.php';


/* =========================================================
   PROTEKSI LOGIN SISWA
========================================================= */
if (
    !isset($_SESSION['nis']) ||
    $_SESSION['role'] !== 'siswa'
) {

    header("Location: login_siswa.php");
    exit();
}


/* =========================================================
   DATA SESSION
========================================================= */
$nis_siswa  = $_SESSION['nis'];
$nama_siswa = $_SESSION['nama_siswa'];

$now = time();


/* =========================================================
   AMBIL DATA TUGAS
========================================================= */
$stmt = $conn->prepare("
    SELECT
        t.id_tugas,
        t.judul_tugas,
        t.deskripsi,
        t.deadline,
        m.nama_mapel,

        (
            SELECT COUNT(*)
            FROM pengumpulan p
            WHERE
                p.id_tugas = t.id_tugas
                AND p.nis_siswa = ?
        ) AS sudah_kumpul

    FROM tugas t

    JOIN mapel m
        ON t.id_mapel = m.id_mapel

    ORDER BY t.deadline ASC
");

$stmt->bind_param("s", $nis_siswa);

$stmt->execute();

$daftar_tugas = $stmt
    ->get_result()
    ->fetch_all(MYSQLI_ASSOC);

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
        Mission Area — P5R E-Learning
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
         TRANSITION + BACKGROUND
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
                href="index.html"
                class="nav-link"
                onclick="navigateP5R('index.html'); return false;"
            >
                HOME
            </a>

            <a
                href="tugas.php"
                class="nav-link"
            >
                MISSIONS
            </a>

        </div>


        <div class="nav-right-auth">

            <span
                class="auth-box login-style"
                style="
                    cursor: default;
                    font-size: 0.82rem;
                "
            >
                👤 <?= htmlspecialchars(strtoupper($nama_siswa)) ?>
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
         POPUP SUCCESS
    ====================================================== -->
    <div
        class="p5r-alert-screen layer-success"
        id="popup-success"
        style="display:none;"
    >

        <div class="card-calling animated-pop">

            <h1 class="font-phantom text-white">
                MISSION ACCOMPLISHED
            </h1>

            <p class="sub-phantom">
                BERKAS TUGAS BERHASIL DIKIRIM
            </p>

            <button
                class="btn-close-p5r"
                onclick="closeP5RAlert('popup-success')"
            >
                CONTINUE
            </button>

        </div>

    </div>


    <!-- =====================================================
         POPUP FAILED
    ====================================================== -->
    <div
        class="p5r-alert-screen layer-failed"
        id="popup-failed"
        style="display:none;"
    >

        <div class="card-failed-calling animated-shake">

            <h1 class="font-phantom text-red">
                DEADLINE EXPIRED
            </h1>

            <p class="sub-phantom">
                STATUS: TUGAS GAGAL DIKUMPULKAN
            </p>

            <button
                class="btn-close-p5r-dark"
                onclick="closeP5RAlert('popup-failed')"
            >
                RETREAT
            </button>

        </div>

    </div>


    <!-- =====================================================
         MISSION BOARD
    ====================================================== -->
    <main class="tugas-wrapper">

        <!-- HEADER -->
        <div class="tugas-header">

            <h1 class="tugas-page-title">
                MISSION BOARD
            </h1>

            <p class="tugas-page-sub">
                Pilih tugas untuk dikumpulkan, Phantom Thief.
            </p>

        </div>


        <!-- EMPTY -->
        <?php if (empty($daftar_tugas)): ?>

            <div class="tugas-empty">

                <p
                    style="
                        font-family:'Bebas Neue',sans-serif;
                        font-size:2rem;
                        letter-spacing:3px;
                    "
                >
                    NO ACTIVE MISSIONS
                </p>

                <p style="margin-top:8px;">
                    Belum ada tugas yang diberikan guru.
                </p>

            </div>

        <?php else: ?>


        <!-- GRID -->
        <div class="tugas-grid">

            <?php foreach ($daftar_tugas as $tugas):

                $deadline_ts = strtotime(
                    $tugas['deadline']
                );

                $is_expired =
                    $now > $deadline_ts;

                $sudah_kumpul =
                    $tugas['sudah_kumpul'] > 0;

                $sisa_waktu =
                    $deadline_ts - $now;

                $sisa_label = '';


                /* =============================================
                   FORMAT SISA WAKTU
                ============================================== */
                if (!$is_expired) {

                    $hari = floor(
                        $sisa_waktu / 86400
                    );

                    $jam = floor(
                        ($sisa_waktu % 86400) / 3600
                    );

                    $menit = floor(
                        ($sisa_waktu % 3600) / 60
                    );


                    if ($hari > 0) {

                        $sisa_label =
                            $hari .
                            ' HARI ' .
                            $jam .
                            ' JAM LAGI';

                    } elseif ($jam > 0) {

                        $sisa_label =
                            $jam .
                            ' JAM ' .
                            $menit .
                            ' MENIT LAGI';

                    } else {

                        $sisa_label =
                            $menit .
                            ' MENIT LAGI';
                    }
                }

            ?>


            <!-- =============================================
                 CARD TUGAS
            ============================================== -->
            <div
                class="
                    tugas-card

                    <?= $sudah_kumpul
                        ? 'card-done'
                        : (
                            $is_expired
                            ? 'card-expired'
                            : 'card-active'
                        )
                    ?>
                "
            >

                <!-- TOP -->
                <div class="tugas-card-top">

                    <span class="tugas-mapel-badge">

                        <?= strtoupper(
                            htmlspecialchars(
                                $tugas['nama_mapel']
                            )
                        ) ?>

                    </span>


                    <span
                        class="
                            tugas-status-badge

                            <?= $sudah_kumpul
                                ? 'badge-done'
                                : (
                                    $is_expired
                                    ? 'badge-late'
                                    : 'badge-open'
                                )
                            ?>
                        "
                    >

                        <?= $sudah_kumpul
                            ? '✓ SUBMITTED'
                            : (
                                $is_expired
                                ? '✕ EXPIRED'
                                : '● OPEN'
                            )
                        ?>

                    </span>

                </div>


                <!-- TITLE -->
                <h2 class="tugas-title">

                    <?= htmlspecialchars(
                        $tugas['judul_tugas']
                    ) ?>

                </h2>


                <!-- DESC -->
                <p class="tugas-desc">

                    <?= nl2br(
                        htmlspecialchars(
                            $tugas['deskripsi']
                        )
                    ) ?>

                </p>


                <!-- DEADLINE -->
                <div class="tugas-deadline">

                    <span class="deadline-label">
                        DEADLINE:
                    </span>

                    <span
                        class="
                            deadline-val
                            <?= $is_expired ? 'text-red' : '' ?>
                        "
                    >

                        <?= date(
                            'd M Y — H:i',
                            $deadline_ts
                        ) ?>

                    </span>

                </div>


                <!-- TIMER -->
                <?php if (!$is_expired && !$sudah_kumpul): ?>

                    <div class="tugas-timer">

                        ⏱ <?= $sisa_label ?>

                    </div>

                <?php endif; ?>


                <!-- BUTTON -->
                <?php if (!$sudah_kumpul): ?>

                    <button
                        class="btn-upload-tugas"

                        onclick="
                            openUploadModal(
                                <?= $tugas['id_tugas'] ?>,
                                '<?= addslashes(
                                    htmlspecialchars(
                                        $tugas['judul_tugas']
                                    )
                                ) ?>'
                            )
                        "
                    >

                        <?= $is_expired
                            ? '⚠ UPLOAD (TERLAMBAT)'
                            : '⚡ EXECUTE MISSION'
                        ?>

                    </button>

                <?php else: ?>

                    <div
                        class="
                            btn-upload-tugas
                            btn-done-state
                        "
                    >
                        ✓ MISSION COMPLETE
                    </div>

                <?php endif; ?>

            </div>

            <?php endforeach; ?>

        </div>

        <?php endif; ?>


        <!-- BACK BUTTON -->
        <div
            style="
                margin-top:28px;
                padding-bottom:60px;
            "
        >

            <button
                onclick="
                    navigateP5R('index.html');
                    return false;
                "
                class="btn-back"
            >
                ◀ RETURN TO HIDEOUT
            </button>

        </div>

    </main>


    <!-- =====================================================
         MODAL UPLOAD
    ====================================================== -->
    <div
        class="p5r-modal-overlay"
        id="modal-upload"
        style="display:none;"
    >

        <div class="p5r-modal upload-modal">

            <!-- HEADER -->
            <div class="modal-header">

                <h2
                    class="modal-title"
                    id="modal-mission-title"
                >
                    UPLOAD ASSIGNMENT
                </h2>

                <button
                    class="modal-close"
                    onclick="closeModal('modal-upload')"
                >
                    ✕
                </button>

            </div>


            <!-- BODY -->
            <div class="modal-body">

                <form
                    action="proses_tugas.php"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    <!-- ID TUGAS -->
                    <input
                        type="hidden"
                        name="id_tugas"
                        id="modal-id-tugas"
                    >


                    <!-- NIS -->
                    <input
                        type="hidden"
                        name="nis_siswa"
                        value="<?= htmlspecialchars($nis_siswa) ?>"
                    >


                    <!-- OPERATIVE -->
                    <div class="form-group-p5r">

                        <label>
                            OPERATIVE:
                        </label>

                        <input
                            type="text"
                            class="input-phantom"

                            value="<?= htmlspecialchars(
                                strtoupper($nama_siswa)
                            ) ?>"

                            readonly

                            style="
                                transform:none;
                                opacity:0.7;
                            "
                        >

                    </div>


                    <!-- FILE -->
                    <div class="file-drop-zone">

                        <input
                            type="file"
                            name="file_tugas"
                            accept=".pdf,.docx"
                            required
                            id="file-input"
                        >

                        <label for="file-input">

                            📁 PILIH FILE
                            (.PDF / .DOCX)

                        </label>

                    </div>


                    <!-- SUBMIT -->
                    <button
                        type="submit"
                        name="submit_tugas"
                        class="btn-phantom-submit"
                        style="transform:none;"
                    >
                        ⚡ EXECUTE MISSION
                    </button>

                </form>

            </div>

        </div>

    </div>


    <!-- =====================================================
         FOOTER
    ====================================================== -->
    <footer class="p5r-footer-bar">

        <span>
            SMKN 1 // XI RPL 2 // PHANTOM THIEVES
        </span>

        <span>
            PERSONA 5 ROYAL E-LEARNING SYSTEM
        </span>

    </footer>


    <!-- =====================================================
         JAVASCRIPT
    ====================================================== -->
    <script src="script.js"></script>

    <script>

        function openUploadModal(
            idTugas,
            judulTugas
        ) {

            document.getElementById(
                'modal-id-tugas'
            ).value = idTugas;


            document.getElementById(
                'modal-mission-title'
            ).textContent = judulTugas;


            openModal('modal-upload');
        }

    </script>

</body>
</html>