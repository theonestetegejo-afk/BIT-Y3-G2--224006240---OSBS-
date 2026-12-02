<?php require_once '../app/Helpers/security.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Features - School Bus System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .page-container { max-width: 800px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #0b3d91; margin-bottom: 20px; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 15px; padding-left: 30px; position: relative; }
        li i { position: absolute; left: 0; top: 4px; color: #2e7d32; }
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
            <a href="about.php"><i class="fa-solid fa-circle-info"></i> About</a>
            <a href="features.php" class="active"><i class="fa-solid fa-star"></i> Features</a>
            <a href="contact.php"><i class="fa-solid fa-envelope"></i> Contact</a>
        </nav>
    </header>
    <div class="page-container">
        <h1>System Features</h1>
        <ul>
            <li><i class="fa-solid fa-check-circle"></i> <strong>Real-Time Boarding:</strong> Drivers can instantly mark students as boarded.</li>
            <li><i class="fa-solid fa-check-circle"></i> <strong>Safe Alighting:</strong> Record when students exit the bus safely.</li>
            <li><i class="fa-solid fa-check-circle"></i> <strong>Parent Portal:</strong> Parents can view their children's travel history.</li>
            <li><i class="fa-solid fa-check-circle"></i> <strong>Admin Management:</strong> Complete control over users, buses, and students.</li>
            <li><i class="fa-solid fa-check-circle"></i> <strong>Live Search:</strong> AJAX-powered search for instant attendance record filtering.</li>
        </ul>
        <a href="index.php" style="color: #1565c0; text-decoration: none;">&larr; Back to Home</a>
    </div>
</body>
</html>