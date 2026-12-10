
<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Default form data
$data = [
    "nama" => "",
    "no_ic" => "",
    "email" => "",
    "tarikh" => "",
    "sebab" => ""
];

$errors = [];

// Select data source
$source = $_GET["source"] ?? "mysql";

// Read data from Session
if ($source == "session") {

    if (isset($_SESSION["permohonan"])) {
        $data = array_merge(
            $data,
            $_SESSION["permohonan"]
        );
    }

// Read data from Cookies
} elseif ($source == "cookies") {

    foreach ($data as $key => $value) {
        if (isset($_COOKIE[$key])) {
            $data[$key] = $_COOKIE[$key];
        }
    }

// Read data from MySQL
} else {

    $source = "mysql";

    $result = $conn->query(
        "SELECT nama, no_ic, email, tarikh, sebab
         FROM permohonan
         ORDER BY id ASC
         LIMIT 1"
    );

    if ($result && $result->num_rows > 0) {
        $data = array_merge(
            $data,
            $result->fetch_assoc()
        );
    }
}

// Display validation errors
if (isset($_SESSION["errors"])) {

    $errors = $_SESSION["errors"];

    $data = array_merge(
        $data,
        $_SESSION["old_data"] ?? []
    );

    unset($_SESSION["errors"]);
    unset($_SESSION["old_data"]);
}

// Function to display errors
function displayError($errors, $field) {

    if (isset($errors[$field])) {

        echo '<div class="text-danger small mt-1">'
            . htmlspecialchars($errors[$field])
            . '</div>';
    }
}

$conn->close();

// Load interface
require "borang.view.php";
?>
