<?php

/* =========================================================
   CALENDAR PAGE
   PERSONA 5 ROYAL E-LEARNING
========================================================= */

session_start();

require_once 'koneksi.php';


/* =========================================================
   AMBIL SEMUA DEADLINE TUGAS
========================================================= */
$events = [];

$query = $conn->query("
    SELECT
        t.judul_tugas,
        t.deadline,
        m.nama_mapel

    FROM tugas t

    JOIN mapel m
        ON t.id_mapel = m.id_mapel

    ORDER BY t.deadline ASC
");


while ($row = $query->fetch_assoc()) {

    $events[] = $row;
}


/* =========================================================
   JSON EVENTS
========================================================= */
$events_json = json_encode($events);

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
        Calendar — P5R E-Learning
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
                href="index.html"
                class="nav-link"

                onclick="
                    navigateP5R('index.html');
                    return false;
                "
            >
                HOME
            </a>


            <a
                href="kalender.php"
                class="nav-link"

                style="color:var(--red);"
            >
                CALENDAR
            </a>


            <a
                href="artikel.php"
                class="nav-link"

                onclick="
                    navigateP5R('artikel.php');
                    return false;
                "
            >
                ARTIKEL
            </a>


            <a
                href="mapel.php"
                class="nav-link"

                onclick="
                    navigateP5R('mapel.php');
                    return false;
                "
            >
                MAPEL
            </a>

        </div>


        <div class="nav-right-auth">

            <a
                href="login_guru.php"
                class="auth-box login-style"
            >
                TEACHER AREA
            </a>


            <a
                href="login_siswa.php"
                class="auth-box signin-style"
            >
                SIGN IN
            </a>

        </div>

    </nav>


    <!-- =====================================================
         CONTENT
    ====================================================== -->
    <main class="tugas-wrapper">

        <!-- HEADER -->
        <section class="tugas-header">

            <h1 class="tugas-page-title">
                ACADEMIC CALENDAR
            </h1>

            <p class="tugas-page-sub">
                Semua deadline misi dan jadwal penting
                kelas XI RPL 2.
            </p>

        </section>


        <!-- =================================================
             CALENDAR LAYOUT
        ================================================== -->
        <section class="cal-layout">

            <!-- =============================================
                 CALENDAR GRID
            ============================================== -->
            <div class="cal-grid-wrap">

                <!-- NAV -->
                <div class="cal-nav">

                    <button
                        class="cal-btn"
                        onclick="changeMonth(-1)"
                    >
                        ◀
                    </button>


                    <h2
                        class="cal-month-label"
                        id="cal-month-label"
                    >
                        —
                    </h2>


                    <button
                        class="cal-btn"
                        onclick="changeMonth(1)"
                    >
                        ▶
                    </button>

                </div>


                <!-- HEADER HARI -->
                <div class="cal-days-header">

                    <span>SUN</span>
                    <span>MON</span>
                    <span>TUE</span>
                    <span>WED</span>
                    <span>THU</span>
                    <span>FRI</span>
                    <span>SAT</span>

                </div>


                <!-- GRID -->
                <div
                    class="cal-grid"
                    id="cal-grid"
                ></div>

            </div>


            <!-- =============================================
                 EVENT LIST
            ============================================== -->
            <aside class="cal-event-list">

                <h3 class="cal-event-title">
                    UPCOMING DEADLINES
                </h3>


                <?php if (empty($events)): ?>

                    <p
                        style="
                            color:#333;
                            font-family:'Barlow Condensed',sans-serif;
                            padding:20px 0;
                        "
                    >
                        Tidak ada deadline aktif.
                    </p>

                <?php else: ?>


                    <?php foreach ($events as $ev): ?>

                    <div
                        class="
                            cal-event-item

                            <?= strtotime($ev['deadline']) < time()
                                ? 'ev-expired'
                                : 'ev-active'
                            ?>
                        "
                    >

                        <!-- MAPEL -->
                        <span class="ev-mapel">

                            <?= strtoupper(
                                htmlspecialchars(
                                    $ev['nama_mapel']
                                )
                            ) ?>

                        </span>


                        <!-- JUDUL -->
                        <span class="ev-title">

                            <?= htmlspecialchars(
                                $ev['judul_tugas']
                            ) ?>

                        </span>


                        <!-- TANGGAL -->
                        <span class="ev-date">

                            <?= date(
                                'd M Y — H:i',
                                strtotime($ev['deadline'])
                            ) ?>

                        </span>

                    </div>

                    <?php endforeach; ?>


                <?php endif; ?>

            </aside>

        </section>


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
                    navigateP5R('index.html');
                    return false;
                "

                class="btn-back"
            >
                ◀ RETURN TO HOME
            </button>

        </div>

    </main>


    <!-- =====================================================
         FOOTER
    ====================================================== -->
    <footer class="p5r-footer-bar">

        <span>
            SMKN 1 // XI RPL 2 // ACADEMIC CALENDAR
        </span>

        <span>
            PERSONA 5 ROYAL E-LEARNING SYSTEM
        </span>

    </footer>


    <!-- =====================================================
         SCRIPT
    ====================================================== -->
    <script src="script.js"></script>

    <script>

    /* =====================================================
       EVENTS DARI DATABASE
    ====================================================== */
    const DB_EVENTS = <?= $events_json ?>;


    /* =====================================================
       CURRENT DATE
    ====================================================== */
    let currentYear;
    let currentMonth;


    /* =====================================================
       INIT
    ====================================================== */
    function init() {

        const now = new Date();

        currentYear  = now.getFullYear();
        currentMonth = now.getMonth();

        renderCalendar();
    }


    /* =====================================================
       GANTI BULAN
    ====================================================== */
    function changeMonth(dir) {

        currentMonth += dir;

        if (currentMonth > 11) {

            currentMonth = 0;
            currentYear++;

        }

        if (currentMonth < 0) {

            currentMonth = 11;
            currentYear--;

        }

        renderCalendar();
    }


    /* =====================================================
       RENDER CALENDAR
    ====================================================== */
    function renderCalendar() {

        const months = [
            'JANUARY',
            'FEBRUARY',
            'MARCH',
            'APRIL',
            'MAY',
            'JUNE',
            'JULY',
            'AUGUST',
            'SEPTEMBER',
            'OCTOBER',
            'NOVEMBER',
            'DECEMBER'
        ];


        document.getElementById(
            'cal-month-label'
        ).textContent =
            months[currentMonth]
            + ' '
            + currentYear;


        const grid = document.getElementById(
            'cal-grid'
        );

        grid.innerHTML = '';


        const firstDay = new Date(
            currentYear,
            currentMonth,
            1
        ).getDay();


        const daysInMonth = new Date(
            currentYear,
            currentMonth + 1,
            0
        ).getDate();


        const today = new Date();


        /* ================================================
           SET DEADLINE
        ================================================= */
        const deadlineDays = new Set();

        DB_EVENTS.forEach(ev => {

            const d = new Date(
                ev.deadline.replace(' ', 'T')
            );

            if (
                d.getFullYear() === currentYear &&
                d.getMonth() === currentMonth
            ) {

                deadlineDays.add(
                    d.getDate()
                );
            }
        });


        /* ================================================
           BLANK CELL
        ================================================= */
        for (let i = 0; i < firstDay; i++) {

            const blank = document.createElement('div');

            blank.className =
                'cal-cell cal-blank';

            grid.appendChild(blank);
        }


        /* ================================================
           DAYS
        ================================================= */
        for (let d = 1; d <= daysInMonth; d++) {

            const cell = document.createElement('div');

            cell.className = 'cal-cell';

            cell.textContent = d;


            const isToday =
                d === today.getDate()
                &&
                currentMonth === today.getMonth()
                &&
                currentYear === today.getFullYear();


            const isDeadline =
                deadlineDays.has(d);


            if (isToday) {

                cell.classList.add(
                    'cal-today'
                );
            }


            if (isDeadline) {

                cell.classList.add(
                    'cal-deadline'
                );
            }


            grid.appendChild(cell);
        }
    }


    /* =====================================================
       START
    ====================================================== */
    init();

    </script>

</body>
</html>