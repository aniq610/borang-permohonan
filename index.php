<?php
session_start();

// Pastikan akses hanya melalui kaedah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// Sambungan ke pangkalan data MySQL
$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan pangkalan data gagal: " . mysqli_connect_error());
}

// Ambil dan bersihkan input daripada borang
$nama   = trim($_POST['nama'] ?? '');
$no_ic  = trim($_POST['no_ic'] ?? '');
$emel   = trim($_POST['emel'] ?? '');
$tarikh = trim($_POST['tarikh'] ?? '');
$masa   = trim($_POST['masa'] ?? '');
$sebab  = trim($_POST['sebab'] ?? '');

$errors = [];

// Validasi PHP
if ($nama === '') {
    $errors['nama'] = "Sila isi nama penuh.";
}

if ($no_ic === '') {
    $errors['no_ic'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($no_ic)) {
    $errors['no_ic'] = "Nombor kad pengenalan mestilah angka semata-mata.";
} elseif (strlen($no_ic) !== 12) {
    $errors['no_ic'] = "Nombor kad pengenalan mestilah 12 digit.";
}

if ($emel === '') {
    $errors['emel'] = "Sila isi alamat e-mel.";
} elseif (!filter_var($emel, FILTER_VALIDATE_EMAIL)) {
    $errors['emel'] = "E-mel anda tidak lengkap.";
}

if ($tarikh === '') {
    $errors['tarikh'] = "Sila pilih tarikh cuti.";
}

if ($masa === '') {
    $errors['masa'] = "Sila pilih masa sasaran bangun.";
}

if ($sebab === '') {
    $errors['sebab'] = "Sila nyatakan sebab bangun awal.";
}

$data_input = [
    'nama'   => $nama,
    'no_ic'  => $no_ic,
    'emel'   => $emel,
    'tarikh' => $tarikh,
    'masa'   => $masa,
    'sebab'  => $sebab
];

// Jika terdapat ralat validasi, simpan ralat dan input asal dalam session lalu kembali ke index.php
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $data_input;
    header("Location: index.php");
    exit();
}

// 1. Simpan ke dalam SESSION
$_SESSION['permohonan'] = $data_input;

// 2. Simpan ke dalam COOKIES (ditetapkan tamat tempoh selepas 2 minit / 120 saat untuk ujian)
setcookie('permohonan', json_encode($data_input), time() + 120, "/");

// 3. Simpan ke dalam MYSQL (Hanya 1 data: INSERT kali pertama, UPDATE untuk seterusnya)
$nama_db   = mysqli_real_escape_string($conn, $nama);
$no_ic_db  = mysqli_real_escape_string($conn, $no_ic);
$emel_db   = mysqli_real_escape_string($conn, $emel);
$tarikh_db = mysqli_real_escape_string($conn, $tarikh);
$masa_db   = mysqli_real_escape_string($conn, $masa);
$sebab_db  = mysqli_real_escape_string($conn, $sebab);

$semak = mysqli_query($conn, "SELECT id FROM permohonan WHERE id = 1");

if ($semak && mysqli_num_rows($semak) > 0) {
    $sql = "UPDATE permohonan SET 
                nama = '$nama_db', 
                no_ic = '$no_ic_db', 
                emel = '$emel_db', 
                tarikh = '$tarikh_db', 
                masa = '$masa_db', 
                sebab = '$sebab_db' 
            WHERE id = 1";
} else {
    $sql = "INSERT INTO permohonan (id, nama, no_ic, emel, tarikh, masa, sebab) 
            VALUES (1, '$nama_db', '$no_ic_db', '$emel_db', '$tarikh_db', '$masa_db', '$sebab_db')";
}

mysqli_query($conn, $sql);
mysqli_close($conn);

// Terus balik ke index.php dan paparkan semula data yang diisi tadi
header("Location: index.php?sumber=session");
exit();
?>