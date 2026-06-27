<?php
// DB Connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_portal";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname   = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middlename  = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lastname    = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $dob         = mysqli_real_escape_string($conn, $_POST['dob']);
    $gender      = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone       = mysqli_real_escape_string($conn, $_POST['phone']);
    $address     = mysqli_real_escape_string($conn, $_POST['address']);
    $state       = mysqli_real_escape_string($conn, $_POST['state']);
    $lga         = mysqli_real_escape_string($conn, $_POST['lga']);
    $nextofkin   = mysqli_real_escape_string($conn, $_POST['nextofkin']);
    $jambscore   = mysqli_real_escape_string($conn, $_POST['jambscore']);
    $status      = "undecided";

    // Handle image upload
    $image = "default.png";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename  = $_FILES['image']['name'];
        $tmp       = $_FILES['image']['tmp_name'];
        $ext       = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $newname = time() . "_" . $filename;
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            move_uploaded_file($tmp, $uploadDir . $newname);
            $image = $newname;
        }
    }

    $sql = "INSERT INTO students 
            (firstname, middlename, lastname, email, dob, gender, phone, address, state, lga, nextofkin, jambscore, status, image)
            VALUES 
            ('$firstname','$middlename','$lastname','$email','$dob','$gender','$phone','$address','$state','$lga','$nextofkin','$jambscore','$status','$image')";

    if (mysqli_query($conn, $sql)) {
        header("Location: view.php?id=" . mysqli_insert_id($conn) . "&success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
