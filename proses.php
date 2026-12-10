
<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Get form data
$data = [
    "nama" => trim($_POST["nama"] ?? ""),
    "no_ic" => trim($_POST["no_ic"] ?? ""),
    "email" => trim($_POST["email"] ?? ""),
    "tarikh" => trim($_POST["tarikh"] ?? ""),
    "sebab" => trim($_POST["sebab"] ?? "")
];

$source = $_POST["source"] ?? "mysql";

if (!in_array($source, ["session", "cookies", "mysql"])) {
    $source = "mysql";
}

// Validation
$errors = [];

if ($data["nama"] == "") {
    $errors["nama"] = "Nama wajib diisi.";
}

if ($data["no_ic"] == "") {
    $errors["no_ic"] = "Nombor IC wajib diisi.";
} elseif (!preg_match("/^[0-9]+$/", $data["no_ic"])) {
    $errors["no_ic"] = "Nombor IC mesti mengandungi nombor sahaja.";
} elseif (strlen($data["no_ic"]) != 12) {
    $errors["no_ic"] = "Nombor IC mesti mempunyai 12 digit.";
}

if ($data["email"] == "") {
    $errors["email"] = "Email wajib diisi.";
} elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Format email tidak sah.";
}

$date = DateTime::createFromFormat("!Y-m-d", $data["tarikh"]);

if ($data["tarikh"] == "") {
    $errors["tarikh"] = "Tarikh wajib dipilih.";
} elseif (!$date || $date->format("Y-m-d") != $data["tarikh"]) {
    $errors["tarikh"] = "Format tarikh tidak sah.";
}

if ($data["sebab"] == "") {
    $errors["sebab"] = "Sebab permohonan wajib diisi.";
}

// If validation fails
if (!empty($errors)) {

    $_SESSION["errors"] = $errors;
    $_SESSION["old_data"] = $data;

    $conn->close();

    header("Location: index.php?source=" . $source);
    exit();
}

// Save data into Session
$_SESSION["permohonan"] = $data;

// Save data into Cookies (5 minutes)
foreach ($data as $key => $value) {
    setcookie($key, $value, time() + 300, "/");
}

// Save data into MySQL
$result = $conn->query(
    "SELECT id FROM permohonan ORDER BY id ASC LIMIT 1"
);

if ($result && $result->num_rows > 0) {

    // Update existing record
    $row = $result->fetch_assoc();
    $id = $row["id"];

    $stmt = $conn->prepare(
        "UPDATE permohonan
         SET nama=?, no_ic=?, email=?, tarikh=?, sebab=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "sssssi",
        $data["nama"],
        $data["no_ic"],
        $data["email"],
        $data["tarikh"],
        $data["sebab"],
        $id
    );

} else {

    // Insert first record
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
         (nama, no_ic, email, tarikh, sebab)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $data["nama"],
        $data["no_ic"],
        $data["email"],
        $data["tarikh"],
        $data["sebab"]
    );
}

if (!$stmt->execute()) {
    die("Database error: " . $stmt->error);
}

$stmt->close();
$conn->close();

// Return to form
header("Location: index.php?source=" . $source);
exit();
?>
