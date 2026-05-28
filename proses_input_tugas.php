<?php

/* =========================================================
   PROSES INPUT TUGAS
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
   VALIDASI FORM
========================================================= */
if (!isset($_POST['submit_tugas_guru'])) {

    header("Location: dashboard_guru.php");
    exit();
}


/* =========================================================
   AMBIL DATA FORM
========================================================= */
$id_mapel = intval(
    $_POST['id_mapel']
);

$judul_tugas = trim(
    $_POST['judul_tugas']
);

$deskripsi = trim(
    $_POST['deskripsi']
);

$deadline = $_POST['deadline'];


/* =========================================================
   VALIDASI MAPEL
========================================================= */
$check_mapel = $conn->prepare("
    SELECT id_mapel
    FROM mapel
    WHERE id_mapel = ?
");

$check_mapel->bind_param(
    "i",
    $id_mapel
);

$check_mapel->execute();

$result_mapel = $check_mapel
    ->get_result();


/* =========================================================
   MAPEL TIDAK VALID
========================================================= */
if ($result_mapel->num_rows === 0) {

    header(
        "Location: dashboard_guru.php?status=failed"
    );

    exit();
}


/* =========================================================
   INSERT TUGAS
========================================================= */
$insert = $conn->prepare("
    INSERT INTO tugas
    (
        id_mapel,
        judul_tugas,
        deskripsi,
        deadline
    )

    VALUES (?, ?, ?, ?)
");


$insert->bind_param(
    "isss",
    $id_mapel,
    $judul_tugas,
    $deskripsi,
    $deadline
);


/* =========================================================
   BERHASIL INPUT
========================================================= */
if ($insert->execute()) {

    header(
        "Location: dashboard_guru.php?status=success"
    );

    exit();
}


/* =========================================================
   GAGAL
========================================================= */
header("Location: dashboard_guru.php");

exit();

?>