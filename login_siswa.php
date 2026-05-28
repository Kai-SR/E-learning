<?php
session_start();
require_once 'koneksi.php';


/* =========================================================
   CEK SESSION LOGIN
========================================================= */
if (
    isset($_SESSION['nis']) &&
    $_SESSION['role'] === 'siswa'
) {
    header("Location: tugas.php");
    exit();
}


/* =========================================================
   DEFAULT
========================================================= */
$error_msg = '';


/* =========================================================
   PROSES LOGIN
========================================================= */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['login_siswa'])
) {

    $nis = trim($_POST['nis']);
    $password = $_POST['password'];


    /* =====================================================
       AMBIL DATA SISWA
    ===================================================== */
    $stmt = $conn->prepare("
        SELECT
            nis,
            nama,
            password
        FROM siswa_xi_rpl2
        WHERE nis = ?
    ");

    $stmt->bind_param("s", $nis);

    $stmt->execute();

    $result = $stmt
        ->get_result()
        ->fetch_assoc();


    /* =====================================================
       VALIDASI LOGIN
    ===================================================== */
    if (
        $result &&
        $password === $result['password']
    ) {

        $_SESSION['nis'] = $result['nis'];

        $_SESSION['nama_siswa'] = $result['nama'];

        $_SESSION['role'] = 'siswa';


        header("Location: tugas.php");
        exit();

    } else {

        $error_msg =
            'NIS atau password salah. Coba lagi, Phantom Thief!';
    }
}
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
        Sign In — P5R E-Learning
    </title>


    <!-- CSS -->
    <link rel="stylesheet" href="style.css">


    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow+Condensed:wght@400;700;900&display=swap"
        rel="stylesheet"
    >

</head>


<body class="bg-velvet">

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

        </div>


        <div class="nav-right-auth">

            <a
                href="login_guru.php"
                class="auth-box login-style"
            >
                TEACHER AREA
            </a>

        </div>

    </nav>


    <!-- =====================================================
         LOGIN BOX
    ====================================================== -->
    <main class="p5r-box-form">

        <span class="title-skew">
            PHANTOM SIGN IN
        </span>


        <!-- ERROR -->
        <?php if ($error_msg): ?>

            <div class="p5r-notice">

                ⚠ <?= htmlspecialchars($error_msg) ?>

            </div>

        <?php endif; ?>


        <!-- FORM -->
        <form
            action="login_siswa.php"
            method="POST"
        >

            <!-- NIS -->
            <div class="form-group-p5r">

                <label>
                    NIS / OPERATIVE ID:
                </label>

                <input
                    type="text"
                    name="nis"
                    required
                    maxlength="10"
                    class="input-phantom"
                    placeholder="Contoh: 00001"
                >

            </div>


            <!-- PASSWORD -->
            <div class="form-group-p5r">

                <label>
                    PASSWORD / ACCESS CODE:
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="input-phantom"
                    placeholder="Default: 123456"
                >

            </div>


            <!-- BUTTON LOGIN -->
            <button
                type="submit"
                name="login_siswa"
                class="btn-phantom-submit"
            >
                🔐 ENTER THE METAVERSE
            </button>

        </form>


        <br>


        <!-- BUTTON BACK -->
        <button
            onclick="navigateP5R('index.html'); return false;"
            class="btn-back"
        >
            ◀ RETURN TO HOME
        </button>

    </main>


    <!-- =====================================================
         FOOTER
    ====================================================== -->
    <footer class="p5r-footer-bar">

        <span>
            SMKN 1 // XI RPL 2 // STUDENT LOGIN
        </span>

        <span>
            Default password: 123456
        </span>

    </footer>


    <!-- JS -->
    <script src="script.js"></script>

</body>
</html>