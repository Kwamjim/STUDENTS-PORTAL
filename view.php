<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_portal";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Connection failed: " . mysqli_connect_error());

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    echo "<p style='text-align:center;margin-top:50px;'>Student not found. <a href='dashboard.php'>Go Back</a></p>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VIEW STUDENT - <?= htmlspecialchars($student['firstname'] . ' ' . $student['lastname']) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; flex-direction: column; }

        nav {
            background-color: #2d1f5e;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo { color: white; font-size: 20px; font-weight: bold; }
        .logo span { color: #e67e22; }
        nav a { color: white; text-decoration: none; margin-left: 20px; font-size: 14px; }

        .container { max-width: 900px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; flex: 1; }

        .success-msg {
            background: #d4edda; color: #155724; padding: 10px 15px;
            border-radius: 5px; margin-bottom: 20px; font-size: 14px;
        }

        .profile-top { display: flex; gap: 30px; margin-bottom: 25px; }

        .profile-img {
            width: 160px; height: 180px;
            background-color: #c8956c;
            border-radius: 5px;
            overflow: hidden;
            display: flex; flex-direction: column;
            align-items: center; justify-content: flex-end;
            padding-bottom: 10px;
        }
        .profile-img img { width: 100%; height: 100%; object-fit: cover; }
        .profile-img .name-tag { color: white; font-size: 14px; font-weight: bold; margin-top: 8px; }
        .profile-img .status-badge {
            background: #5bc0de; color: white;
            padding: 3px 12px; border-radius: 3px; font-size: 12px; margin-top: 4px;
        }

        .section-title {
            background: #d9eaf7; padding: 8px 15px;
            font-weight: bold; color: #333; margin-bottom: 15px;
            border-radius: 3px;
        }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; padding: 0 10px 15px; }
        .info-item { font-size: 14px; color: #444; }
        .info-item span { font-weight: bold; }

        .academics-row {
            display: flex; gap: 30px; flex-wrap: wrap;
            padding: 0 10px 15px; font-size: 14px; color: #444;
        }

        select {
            padding: 5px 10px; border-radius: 4px;
            border: 1px solid #ccc; font-size: 13px; cursor: pointer;
        }

        footer {
            background-color: #2d1f5e; color: white;
            text-align: center; padding: 15px; font-size: 13px; margin-top: 40px;
        }
        .back-link { margin-bottom: 15px; display: inline-block; color: #2d1f5e; font-size: 14px; }
    </style>
</head>
<body>

<nav>
    <div class="logo">star<span>t</span>ocode</div>
    <div>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
    </div>
</nav>

<div class="container">
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-msg">✅ Student record submitted successfully!</div>
    <?php endif; ?>

    <!-- PROFILE TOP -->
    <div class="profile-top">
        <div class="profile-img">
            <?php if ($student['image'] && $student['image'] !== 'default.png'): ?>
                <img src="uploads/<?= htmlspecialchars($student['image']) ?>" alt="Profile">
            <?php else: ?>
                <img src="https://via.placeholder.com/160x140?text=No+Image" alt="No Image">
            <?php endif; ?>
            <div class="name-tag"><?= htmlspecialchars($student['firstname'] . ' ' . $student['lastname']) ?></div>
            <div class="status-badge"><?= htmlspecialchars($student['status']) ?></div>
        </div>

        <div style="flex:1;">
            <div class="section-title">Personal Information</div>
            <div class="info-grid">
                <div class="info-item">Email: <?= htmlspecialchars($student['email']) ?></div>
                <div class="info-item">Gender: <?= htmlspecialchars($student['gender']) ?></div>
                <div class="info-item">Phone Number: <?= htmlspecialchars($student['phone']) ?></div>
                <div class="info-item">Date Of Birth: <?= htmlspecialchars($student['dob']) ?></div>
                <div class="info-item">Address: <?= htmlspecialchars($student['address']) ?></div>
            </div>
        </div>
    </div>

    <!-- OTHER INFO -->
    <div class="section-title">Other Information</div>
    <div class="info-grid" style="margin-bottom:20px;">
        <div class="info-item">State Of Origin: <?= htmlspecialchars($student['state']) ?></div>
        <div class="info-item">Local Govt: <?= htmlspecialchars($student['lga']) ?></div>
    </div>

    <!-- ACADEMICS -->
    <div class="section-title">Academics Related Information</div>
    <div class="academics-row">
        <div class="info-item">Next Of Kin: <?= htmlspecialchars($student['nextofkin']) ?></div>
        <div class="info-item">Jamb Score: <?= htmlspecialchars($student['jambscore']) ?></div>
        <div class="info-item">Status: <?= htmlspecialchars($student['status']) ?></div>
        <div class="info-item">
            Change Status:
            <form action="update_status.php" method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?= $student['id'] ?>">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Change-Status</option>
                    <option value="admitted" <?= $student['status']=='admitted'?'selected':'' ?>>Admitted</option>
                    <option value="undecided" <?= $student['status']=='undecided'?'selected':'' ?>>Undecided</option>
                    <option value="not admitted" <?= $student['status']=='not admitted'?'selected':'' ?>>Not Admitted</option>
                </select>
            </form>
        </div>
    </div>
</div>

<footer>All rights reserved @Startocode 2023</footer>

</body>
</html>
<?php mysqli_close($conn); ?>