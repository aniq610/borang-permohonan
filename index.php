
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

$data = [
    "nama" => "",
    "no_ic" => "",
    "email" => "",
    "tarikh" => "",
    "sebab" => ""
];

$errors = [];
$source = "mysql";

// Pilih sumber data
if (isset($_GET['source'])) {
    $source = $_GET['source'];
}

if ($source == "session") {
    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    }
} elseif ($source == "cookies") {
    foreach ($data as $key => $value) {
        if (isset($_COOKIE[$key])) {
            $data[$key] = $_COOKIE[$key];
        }
    }
} else {
    $result = $conn->query("SELECT * FROM permohonan ORDER BY id ASC LIMIT 1");

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
    }
}

// Paparkan error dari proses.php
if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
    $data = $_SESSION['old_data'];
    unset($_SESSION['errors'], $_SESSION['old_data']);
}

function displayError($errors, $field) {
    if (isset($errors[$field])) {
        echo '<div class="text-danger small mt-1">'
            . htmlspecialchars($errors[$field]) .
            '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?source=session"
           class="btn btn-primary">Session</a>

        <a href="index.php?source=cookies"
           class="btn btn-success">Cookies</a>

        <a href="index.php?source=mysql"
           class="btn btn-dark">MySQL</a>

    </div>

    <div class="card shadow">

        <div class="card-body p-4">

            <h2 class="text-center mb-4">BORANG PERMOHONAN</h2>

            <h5 class="mb-4">
                Permohonan Bangun Awal Di Hari Cuti
            </h5>

            <form action="proses.php" method="POST">

                <input type="hidden" name="source"
                       value="<?php echo htmlspecialchars($source); ?>">

                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama"
                           class="form-control"
                           value="<?php echo htmlspecialchars($data['nama']); ?>">

                    <?php displayError($errors, 'nama'); ?>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        No. Kad Pengenalan <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="no_ic"
                           class="form-control"
                           value="<?php echo htmlspecialchars($data['no_ic']); ?>">

                    <?php displayError($errors, 'no_ic'); ?>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        E-mel <span class="text-danger">*</span>
                    </label>

                    <input type="email" name="email"
                           class="form-control"
                           value="<?php echo htmlspecialchars($data['email']); ?>">

                    <?php displayError($errors, 'email'); ?>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Permohonan <span class="text-danger">*</span>
                    </label>

                    <input type="date" name="tarikh"
                           class="form-control"
                           value="<?php echo htmlspecialchars($data['tarikh']); ?>">

                    <?php displayError($errors, 'tarikh'); ?>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Sebab Permohonan <span class="text-danger">*</span>
                    </label>

                    <textarea name="sebab" class="form-control" rows="4"><?php
                        echo htmlspecialchars($data['sebab']);
                    ?></textarea>

                    <?php displayError($errors, 'sebab'); ?>

                </div>

                <button type="submit"
                        class="btn btn-primary w-100">
                    Submit
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
