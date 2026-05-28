<?php

/* =========================================================
   PROSES TUGAS
   PERSONA 5 ROYAL E-LEARNING
========================================================= */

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
   VALIDASI FORM
========================================================= */
if (!isset($_POST['submit_tugas'])) {

    header("Location: tugas.php");
    exit();
}


/* =========================================================
   AMBIL DATA
========================================================= */
$id_tugas  = intval($_POST['id_tugas']);

/* 
   NIS WAJIB DARI SESSION
   untuk mencegah manipulasi user
*/
$nis_siswa = $_SESSION['nis'];


/* =========================================================
   VALIDASI FILE
========================================================= */
$file_name = $_FILES['file_tugas']['name'];

$file_tmp  = $_FILES['file_tugas']['tmp_name'];

$file_ext  = strtolower(
    pathinfo(
        $file_name,
        PATHINFO_EXTENSION
    )
);

$allowed_ext = ['pdf', 'docx'];


/* =========================================================
   FORMAT FILE SALAH
========================================================= */
if (!in_array($file_ext, $allowed_ext)) {

    echo "
        <script>
            alert(
                'ERROR: Format file harus PDF atau DOCX!'
            );

            window.history.back();
        </script>
    ";

    exit();
}


/* =========================================================
   AMBIL DEADLINE TUGAS
========================================================= */
$query = $conn->prepare("
    SELECT deadline
    FROM tugas
    WHERE id_tugas = ?
");

$query->bind_param(
    "i",
    $id_tugas
);

$query->execute();

$result = $query
    ->get_result()
    ->fetch_assoc();


/* =========================================================
   TUGAS TIDAK DITEMUKAN
========================================================= */
if (!$result) {

    header("Location: tugas.php");
    exit();
}


/* =========================================================
   CEK STATUS DEADLINE
========================================================= */
$deadline = $result['deadline'];

$waktu_kumpul = date(
    'Y-m-d H:i:s'
);


$status_kumpul =
    (
        strtotime($waktu_kumpul)
        >
        strtotime($deadline)
    )
    ? "Terlambat"
    : "Tepat Waktu";


/* =========================================================
   STATUS REDIRECT POPUP
========================================================= */
$redirect_status =
    ($status_kumpul === "Terlambat")
    ? "failed"
    : "success";


/* =========================================================
   FOLDER UPLOAD
========================================================= */
$folder_upload = "uploads/";


if (!is_dir($folder_upload)) {

    mkdir(
        $folder_upload,
        0777,
        true
    );
}


/* =========================================================
   GENERATE NAMA FILE BARU
========================================================= */
$new_file_name =
    time()
    . "_"
    . preg_replace(
        "/[^a-zA-Z0-9.]/",
        "_",
        $file_name
    );


$file_destination =
    $folder_upload
    . $new_file_name;


/* =========================================================
   UPLOAD FILE
========================================================= */
if (
    move_uploaded_file(
        $file_tmp,
        $file_destination
    )
) {

    /* =====================================================
       SIMPAN DATABASE
    ===================================================== */
    $insert = $conn->prepare("
        INSERT INTO pengumpulan
        (
            id_tugas,
            nis_siswa,
            file_tugas,
            waktu_kumpul,
            status_kumpul
        )

        VALUES (?, ?, ?, ?, ?)
    ");


    $insert->bind_param(
        "issss",
        $id_tugas,
        $nis_siswa,
        $new_file_name,
        $waktu_kumpul,
        $status_kumpul
    );


    /* =====================================================
       BERHASIL SIMPAN
    ===================================================== */
    if ($insert->execute()) {

        header(
            "Location: tugas.php?status="
            . $redirect_status
        );

        exit();
    }
}


/* =========================================================
   GAGAL
========================================================= */
header("Location: tugas.php");

exit();

?>