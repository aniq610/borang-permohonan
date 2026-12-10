<?php
session_start();

// Sambungan ke pangkalan data MySQL
$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan pangkalan data gagal: " . mysqli_connect_error());
}

// Tentukan sumber data yang diminta melalui URL (?sumber=session / cookies / mysql)
$sumber = isset($_GET['sumber']) ? $_GET['sumber'] : 'session';

// Sediakan pemboleh ubah asal (kosong)
$data = [
    'nama'   => '',
    'no_ic'  => '',
    'emel'   => '',
    'tarikh' => '',
    'masa'   => '',
    'sebab'  => ''
];

// Ambil ralat dan input lama jika validasi dalam proses.php gagal
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
$old    = isset($_SESSION['old']) ? $_SESSION['old'] : [];

unset($_SESSION['errors']);
unset($_SESSION['old']);

if (!empty($errors)) {
    // Paparkan semula input terakhir pengguna jika terdapat ralat
    $data = array_merge($data, $old);
} else {
    // Paparkan data berdasarkan butang yang ditekan (Session, Cookies, atau MySQL)
    if ($sumber === 'session') {
        if (isset($_SESSION['permohonan'])) {
            $data = $_SESSION['permohonan'];
        }
    } elseif ($sumber === 'cookies') {
        if (isset($_COOKIE['permohonan'])) {
            $cookie_data = json_decode($_COOKIE['permohonan'], true);
            if (is_array($cookie_data)) {
                $data = $cookie_data;
            }
        }
    } elseif ($sumber === 'mysql') {
        $result = mysqli_query($conn, "SELECT * FROM permohonan WHERE id = 1");
        if ($result && mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
        }
    }
}

mysqli_close($conn);

require 'borang.view.php';