
<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "borang_permohonan";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Ambil data daripada borang
$nama = trim($_POST['nama'] ?? '');
$no_ic = trim($_POST['no_ic'] ?? '');
$email = trim($_POST['email'] ?? '');
$tarikh = trim($_POST['tarikh'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');
$source = $_POST['source'] ?? 'mysql';

// Simpan data asal
$data = [
    "nama" => $nama,
    "no_ic" => $no_ic,
    "email" => $email,
    "tarikh" => $tarikh,
    "sebab" => $sebab
];

// PHP Validation
$errors = [];

if ($nama == '') {
    $errors['nama'] = "Sila isi nama penuh.";
}

if ($no_ic == '') {
    $errors['no_ic'] = "Sila isi nombor kad pengenalan.";
} elseif (!preg_match('/^[0-9]+$/', $no_ic)) {
    $errors['no_ic'] = "Nombor kad pengenalan mestilah angka semata-mata.";
} elseif (strlen($no_ic) != 12) {
    $errors['no_ic'] = "Nombor kad pengenalan mestilah 12 digit.";
}

if ($email == '') {
    $errors['email'] = "Sila isi alamat e-mel.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "E-mel anda tidak lengkap atau tidak sah.";
}

if ($tarikh == '') {
    $errors['tarikh'] = "Sila pilih tarikh permohonan.";
} elseif (
    !DateTime::createFromFormat('!Y-m-d', $tarikh) ||
    DateTime::createFromFormat('!Y-m-d', $tarikh)->format('Y-m-d') != $tarikh
) {
    $errors['tarikh'] = "Sila pilih tarikh yang sah.";
}

if ($sebab == '') {
    $errors['sebab'] = "Sila nyatakan sebab permohonan.";
}

// Jika terdapat error
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['old_data'] = $data;

    header("Location: index.php?source=" . urlencode($source));
    exit();
}

// 1. SIMPAN DALAM SESSION
$_SESSION['permohonan'] = $data;

// 2. SIMPAN DALAM COOKIES (5 MINIT)
foreach ($data as $key => $value) {
    setcookie($key, $value, [
        'expires' => time() + 300,
        'path' => '/',
        'samesite' => 'Lax'
    ]);
}

// 3. SIMPAN DALAM MYSQL
// Semak sama ada rekod sudah wujud
$result = $conn->query(
    "SELECT id FROM permohonan ORDER BY id ASC LIMIT 1"
);

if ($result->num_rows > 0) {

    // UPDATE jika rekod sudah ada
    $row = $result->fetch_assoc();
    $id = $row['id'];

    $stmt = $conn->prepare(
        "UPDATE permohonan
         SET nama=?, no_ic=?, email=?, tarikh=?, sebab=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "sssssi",
        $nama,
        $no_ic,
        $email,
        $tarikh,
        $sebab,
        $id
    );

} else {

    // INSERT jika rekod belum ada
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
         (nama, no_ic, email, tarikh, sebab)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $nama,
        $no_ic,
        $email,
        $tarikh,
        $sebab
    );
}

if (!$stmt->execute()) {
    die("Database error: " . $stmt->error);
}

$stmt->close();
$conn->close();

// Kembali ke borang
header("Location: index.php?source=" . urlencode($source));
exit();
?>
