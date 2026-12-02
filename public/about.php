<?php require_once '../app/Helpers/security.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - School Bus System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .page-container { max-width: 800px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #0b3d91; margin-bottom: 20px; }
        p { line-height: 1.6; margin-bottom: 15px; color: #444; }
    </style>
</head>
<body>
    <header>
        <div class="logo-container">
            <div class="logo-icon"><i class="fa-solid fa-bus"></i></div>
            <div class="logo-text"><h1>Online School Bus<br>Attendance System</h1></div>
        </div>
        <nav>
            <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
            <a href="about.php" class="active"><i class="fa-solid fa-circle-info"></i> About</a>
            <a href="features.php"><i class="fa-solid fa-star"></i> Features</a>
            <a href="contact.php"><i class="fa-solid fa-envelope"></i> Contact</a>
        </nav>
    </header>
    <div class="page-container">
        <h1>About Our System</h1>
        <p>The Online School Bus Attendance System is a modern web-based application designed to prioritize student safety during transportation. By digitizing the boarding and alighting process, we eliminate manual errors and provide parents with real-time peace of mind.</p>
        <p>Developed as a University of Rwanda BIT Level 3 project, this system emphasizes secure data handling, role-based access control, and a user-friendly interface for administrators, drivers, and parents.</p>
        <a href="index.php" style="color: #1565c0; text-decoration: none;">&larr; Back to Home</a>
    </div>
</body>
</html>