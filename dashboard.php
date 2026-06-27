<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_portal";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Search/filter inputs
$name      = isset($_GET['name'])   ? mysqli_real_escape_string($conn, $_GET['name'])   : '';
$status    = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$gender    = isset($_GET['gender']) ? mysqli_real_escape_string($conn, $_GET['gender']) : '';
$jambscore = isset($_GET['jambscore']) ? mysqli_real_escape_string($conn, $_GET['jambscore']) : '';

$where = "WHERE 1=1";
if ($name)      $where .= " AND CONCAT(firstname,' ',middlename,' ',lastname) LIKE '%$name%'";
if ($status)    $where .= " AND status = '$status'";
if ($gender)    $where .= " AND gender = '$gender'";
if ($jambscore) $where .= " AND jambscore = '$jambscore'";

$result = mysqli_query($conn, "SELECT * FROM students $where ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DASHBOARD - ALL STUDENTS</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; flex-direction: column; }

        nav {
            background-color: #2d1f5e; padding: 15px 30px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .logo { color: white; font-size: 20px; font-weight: bold; }
        .logo span { color: #e67e22; }
        nav a { color: white; text-decoration: none; margin-left: 20px; font-size: 14px; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; flex: 1; }

        .info-banner {
            background: #d9eaf7; padding: 12px 20px;
            border-radius: 5px; margin-bottom: 20px; font-size: 14px; color: #333;
        }

        .filter-bar {
            display: flex; gap: 10px; flex-wrap: wrap;
            margin-bottom: 20px; align-items: center;
        }
        .filter-bar input, .filter-bar select {
            padding: 8px 12px; border: 1px solid #ccc;
            border-radius: 4px; font-size: 13px; min-width: 160px;
        }
        .filter-bar button {
            background: #2d7bbf; color: white; border: none;
            padding: 8px 20px; border-radius: 4px; cursor: pointer; font-size: 13px;
        }
        .filter-bar button:hover { background: #1f5f9a; }

        table { width: 100%; border-collapse: collapse; background: white; }
        thead { background: #2d1f5e; color: white; }
        th, td { padding: 12px 15px; text-align: center; font-size: 14px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f0f4ff; }

        .view-btn {
            background: #2d7bbf; color: white; border: none;
            padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 13px;
            text-decoration: none; display: inline-block;
        }
        .view-btn:hover { background: #1f5f9a; }

        footer {
            background-color: #2d1f5e; color: white;
            text-align: center; padding: 15px; font-size: 13px; margin-top: 40px;
        }
    </style>
</head>
<body>

<nav>
    <div class="logo">star<span>t</span>ocode</div>
    <div>
        <a href="index.php">Home</a>
        <a href="form.php">Get Started</a>
    </div>
</nav>

<div class="container">
    <div class="info-banner">Info! All students records table</div>

    <!-- FILTER FORM -->
    <form method="GET" action="dashboard.php">
        <div class="filter-bar">
            <input type="text" name="name" placeholder="Search Record By Name Only" value="<?= htmlspecialchars($name) ?>">
            <select name="status">
                <option value="">Select-Admission-Status</option>
                <option value="admitted"     <?= $status=='admitted'?'selected':'' ?>>Admitted</option>
                <option value="undecided"    <?= $status=='undecided'?'selected':'' ?>>Undecided</option>
                <option value="not admitted" <?= $status=='not admitted'?'selected':'' ?>>Not Admitted</option>
            </select>
            <select name="gender">
                <option value="">Select-Gender</option>
                <option value="male"   <?= $gender=='male'?'selected':'' ?>>Male</option>
                <option value="female" <?= $gender=='female'?'selected':'' ?>>Female</option>
            </select>
            <input type="number" name="jambscore" placeholder="Enter Jamb Score" value="<?= htmlspecialchars($jambscore) ?>">
            <button type="submit">search</button>
        </div>
    </form>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>S/n</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Jamb Score</th>
                <th>Admission Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sn = 1;
            if (mysqli_num_rows($result) > 0):
                while ($row = mysqli_fetch_assoc($result)):
            ?>
            <tr>
                <td><?= $sn++ ?></td>
                <td><?= htmlspecialchars($row['firstname'] . ' ' . $row['middlename'] . ' ' . $row['lastname']) ?></td>
                <td><?= htmlspecialchars($row['gender']) ?></td>
                <td><?= htmlspecialchars($row['jambscore']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><a href="view.php?id=<?= $row['id'] ?>" class="view-btn">👁</a></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="6">No records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<footer>All rights reserved @Startocode 2023</footer>

</body>
</html>
<?php mysqli_close($conn); ?>