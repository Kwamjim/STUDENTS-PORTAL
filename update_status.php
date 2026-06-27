<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_portal";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Connection failed: " . mysqli_connect_error());

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = (int)$_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if ($id && $status) {
        $sql = "UPDATE students SET status = '$status' WHERE id = $id";
        mysqli_query($conn, $sql);
    }

    header("Location: view.php?id=$id");
    exit();
}

mysqli_close($conn);
?>
