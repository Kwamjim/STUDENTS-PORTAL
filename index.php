<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDENTS MAIN PORTAL</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        /* Makes footer always stick to bottom */
        html, body {
            height: 100%;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            flex-direction: column;
        }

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

        /* hero grows to fill remaining space between nav and footer */
        .hero {
            flex: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 60px 80px;
            background-color: #fff;
        }

        .hero-text h1 {
            font-size: 42px;
            color: #2d1f5e;
            margin-bottom: 15px;
        }
        .hero-text p {
            color: #e67e22;
            font-size: 16px;
            margin-bottom: 30px;
            max-width: 400px;
        }
        .btn {
            background-color: #e67e22;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover { background-color: #d35400; }

        /* Hero image styling */
        .hero-image img {
            width: 420px;
            max-width: 100%;
            border-radius: 10px;
        }

        footer {
            background-color: #2d1f5e;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 13px;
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

<div class="hero">
    <div class="hero-text">
        <h1>STUDENTS MAIN PORTAL</h1>
        <p>Ustacky Student Portal registration, join us today for your online courses</p>
        <a href="form.php" class="btn">Get Started</a>
    </div>

    <!-- Replace the src below with your actual image path e.g. uploads/image.png -->
    <div class="hero-image">
        <img src="uploads/image.png" alt="Students">
    </div>
</div>

<footer>
    All rights reserved @Startocode 2023
</footer>

</body>
</html>