<?php
session_start();
require_once 'koneksi.php';


/* =========================================================
   CEK SESSION LOGIN
========================================================= */
if (
    isset($_SESSION['id_guru']) &&
    $_SESSION['role'] === 'guru'
) {

    header("Location: dashboard_guru.php");
    exit();
}


/* =========================================================
   DEFAULT
========================================================= */
$error_msg = '';


/* =========================================================
   PROSES LOGIN GURU
========================================================= */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['login_guru'])
) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];


    /* =====================================================
       AMBIL DATA GURU
    ===================================================== */
    $stmt = $conn->prepare("
        SELECT
            id_guru,
            username,
            password,
            nama_guru
        FROM guru
        WHERE username = ?
    ");

    $stmt->bind_param("s", $username);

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

        $_SESSION['id_guru'] = $result['id_guru'];

        $_SESSION['nama_guru'] = $result['nama_guru'];

        $_SESSION['role'] = 'guru';


        header("Location: dashboard_guru.php");
        exit();

    } else {

        $error_msg =
            'Username atau password guru salah!';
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
        Teacher Area — P5R E-Learning
    </title>


    <!-- CSS -->
    <link rel="stylesheet" href="style.css">


    <!-- GOOGLE FONT -->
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
                href="login_siswa.php"
                class="auth-box signin-style"
            >
                STUDENT SIGN IN
            </a>

        </div>

    </nav>


    <!-- =====================================================
         LOGIN FORM
    ====================================================== -->
    <main class="p5r-box-form">

        <span class="title-skew">
            TEACHER ACCESS
        </span>


        <!-- ERROR MESSAGE -->
        <?php if ($error_msg): ?>

            <div class="p5r-notice">

                ⚠ <?= htmlspecialchars($error_msg) ?>

            </div>

        <?php endif; ?>


        <!-- FORM -->
        <form
            action="login_guru.php"
            method="POST"
        >

            <!-- USERNAME -->
            <div class="form-group-p5r">

                <label>
                    USERNAME:
                </label>

                <input
                    type="text"
                    name="username"
                    required
                    class="input-phantom"
                    placeholder="teachersensei"
                >

            </div>


            <!-- PASSWORD -->
            <div class="form-group-p5r">

                <label>
                    PASSWORD:
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="input-phantom"
                    placeholder="••••••••"
                >

            </div>


            <!-- LOGIN BUTTON -->
            <button
                type="submit"
                name="login_guru"
                class="btn-phantom-submit"
            >
                🎓 ENTER TEACHER HIDEOUT
            </button>

        </form>


        <br>


        <!-- BACK BUTTON -->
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
            SMKN 1 // XI RPL 2 // TEACHER AREA
        </span>

        <span>
            Username: teachersensei | Password: guru123
        </span>

    </footer>


    <!-- JAVASCRIPT -->
    <script src="script.js"></script>

</body>
</html>