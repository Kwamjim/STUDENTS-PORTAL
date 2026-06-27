<?php
// Load the JSON file
$jsonData = file_get_contents('states-localgovts.json');
$statesData = json_decode($jsonData, true);
$states = $statesData['states'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDENT PORTAL FORM</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { font-family: Arial, sans-serif; background: #eaf0f7; display: flex; flex-direction: column; }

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

        .form-wrapper { flex: 1;
            max-width: 860px;
            margin: 40px auto;
            background: #eaf0f7;
            padding: 30px;
            border-radius: 6px;
        }

        h2 { text-align: center; font-size: 22px; color: #222; margin-bottom: 6px; }
        .subtitle { text-align: center; color: #e67e22; font-size: 13px; margin-bottom: 20px; }

        .section-bar {
            background: #2d2d4e;
            color: white;
            padding: 10px 15px;
            border-radius: 4px;
            font-size: 15px;
            margin-bottom: 20px;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 16px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .form-group label {
            font-size: 13px;
            color: #333;
            margin-bottom: 5px;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 9px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 13px;
            background: white;
            width: 100%;
        }
        .form-group textarea { resize: vertical; height: 70px; }

        .radio-group {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-top: 8px;
        }
        .radio-group label { font-size: 14px; display: flex; align-items: center; gap: 5px; }

        .submit-btn {
            display: block;
            width: 160px;
            margin: 25px auto 0;
            padding: 11px;
            background: #2d2d4e;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }
        .submit-btn:hover { background: #1a1a38; }

        footer {
            background-color: #2d1f5e;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 13px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<nav>
    <div class="logo">star<span>t</span>ocode</div>
    <div>
        <a href="index.php">Portal</a>
        <a href="dashboard.php">Dashboard</a>
    </div>
</nav>

<div class="form-wrapper">
    <h2>Student Portal Form</h2>
    <p class="subtitle">Please fill in all required information</p>

    <form action="submit.php" method="POST" enctype="multipart/form-data">

        <!-- PERSONAL INFORMATION -->
        <div class="section-bar">Personal Information</div>

        <div class="form-row">
            <div class="form-group">
                <label>Upload Image:</label>
                <input type="file" name="image" accept="image/*">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>FirstName</label>
                <input type="text" name="firstname" placeholder="Enter FirstName" required>
            </div>
            <div class="form-group">
                <label>MiddleName</label>
                <input type="text" name="middlename" placeholder="Enter MiddleName">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>LastName</label>
                <input type="text" name="lastname" placeholder="Enter LastName" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter Email Address" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Date Of Birth</label>
                <input type="date" name="dob">
            </div>
            <div class="form-group">
                <label>Gender</label>
                <div class="radio-group">
                    <label><input type="radio" name="gender" value="male" required> Male</label>
                    <label><input type="radio" name="gender" value="female"> Female</label>
                </div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="Enter PhoneNumber">
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" placeholder="Enter Address"></textarea>
            </div>
        </div>

        <!-- STATE & LGA — powered by JSON -->
        <div class="form-row">
            <div class="form-group">
                <label>State Of Origin</label>
                <select name="state" id="stateSelect" required onchange="loadLGAs(this.value)">
                    <option value="">Select-State</option>
                    <?php foreach ($states as $item): ?>
                        <option value="<?= htmlspecialchars($item['state']) ?>">
                            <?= htmlspecialchars($item['state']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Local Government</label>
                <select name="lga" id="lgaSelect" required>
                    <option value="">Select-Local-Government</option>
                </select>
            </div>
        </div>

        <!-- ACADEMICS -->
        <div class="section-bar">Academics Related Information</div>

        <div class="form-row">
            <div class="form-group">
                <label>Next Of Kin</label>
                <input type="text" name="nextofkin" placeholder="Enter The Name OF NextOfKin">
            </div>
            <div class="form-group">
                <label>Jamb Score</label>
                <input type="number" name="jambscore" placeholder="Enter Jamb Score">
            </div>
        </div>

        <button type="submit" class="submit-btn">Submit</button>

    </form>
</div>

<footer>All rights reserved @Startocode 2023</footer>

<!-- JSON DATA passed to JavaScript -->
<script>
    // PHP embeds the full JSON into a JS variable
    const statesData = <?= $jsonData ?>;

    function loadLGAs(selectedState) {
        const lgaSelect = document.getElementById('lgaSelect');

        // Reset LGA dropdown
        lgaSelect.innerHTML = '<option value="">Select-Local-Government</option>';

        if (!selectedState) return;

        // Find the matching state object
        const stateObj = statesData.states.find(s => s.state === selectedState);

        if (stateObj) {
            stateObj.local.forEach(function(lga) {
                const option = document.createElement('option');
                option.value = lga;
                option.textContent = lga;
                lgaSelect.appendChild(option);
            });
        }
    }
</script>

</body>
</html>