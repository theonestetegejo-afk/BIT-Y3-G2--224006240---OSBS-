<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online School Bus Attendance System</title>
    <!-- Link to our CSS file -->
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <!-- FontAwesome for Icons (Free CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Added Google Fonts for that professional look -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <!-- HEADER -->
    <header>
        <div class="logo-container">
            <div class="logo-icon"><i class="fa-solid fa-bus"></i></div>
            <div class="logo-text">
                <h1>Online School Bus<br>Attendance System</h1>
                <p>Safe Ride • Smart Monitor • Better Tomorrow</p>
            </div>
        </div>
        <nav>
            <a href="index.php?page=home" class="active"><i class="fa-solid fa-house"></i> Home</a>
            <a href="about.php"><i class="fa-solid fa-circle-info"></i> About</a>
            <a href="features.php"><i class="fa-solid fa-star"></i> Features</a>
            <a href="contact.php"><i class="fa-solid fa-envelope"></i> Contact</a>
        </nav>
        <div class="header-buttons">
            <a href="login.php" class="btn-login"><i class="fa-solid fa-user"></i> Login</a>
            <a href="register.php" class="btn-register"><i class="fa-solid fa-user-plus"></i> Register</a>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Online School Bus<br><span>Attendance System</span></h1>
            <p>Track student boarding and alighting in real-time,<br>and let parents stay informed.</p>
            
            <!-- The motto line was removed from here -->

            <div class="hero-buttons">
                <a href="register.php" class="btn-primary"><i class="fa-solid fa-arrow-right"></i> Get Started</a>
                <a href="#" class="btn-secondary"><i class="fa-solid fa-play"></i> Watch Demo</a>
            </div>
        </div>
        <!-- YOUR IMAGE PATH IS EXACTLY AS YOU HAD IT -->
        <div class="hero-image">
            <img src="../public/assets/images/hero-bus.jpg" alt="School Bus">
        </div>
    </section>

    <!-- ROLE CARDS -->
    <section class="roles">
        <div class="role-card">
            <div class="role-header">
                <div class="role-avatar"><i class="fa-solid fa-user-tie"></i></div>
                <h3>For Administrators</h3>
            </div>
            <ul>
                <li><i class="fa-solid fa-check"></i> Manage users, buses and students</li>
                <li><i class="fa-solid fa-check"></i> View reports and attendance logs</li>
                <li><i class="fa-solid fa-check"></i> Ensure smooth operations</li>
            </ul>
            <a href="login.php" class="btn-role">Access Admin Panel <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        
        <div class="role-card">
            <div class="role-header">
                <div class="role-avatar"><i class="fa-solid fa-id-card"></i></div>
                <h3>For Drivers</h3>
            </div>
            <ul>
                <li><i class="fa-solid fa-check"></i> Record boarding and alighting</li>
                <li><i class="fa-solid fa-check"></i> View assigned bus</li>
                <li><i class="fa-solid fa-check"></i> Keep accurate logs</li>
            </ul>
            <a href="login.php" class="btn-role">Access Driver Panel <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="role-card">
            <div class="role-header">
                <div class="role-avatar"><i class="fa-solid fa-users"></i></div>
                <h3>For Parents</h3>
            </div>
            <ul>
                <li><i class="fa-solid fa-check"></i> View your children's attendance</li>
                <li><i class="fa-solid fa-check"></i> Check boarding & alighting times</li>
                <li><i class="fa-solid fa-check"></i> Stay informed anytime</li>
            </ul>
            <a href="login.php" class="btn-role">Access Parent Portal <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="how-it-works">
        <h2>How It Works</h2>
        <div class="steps-container">
            <div class="step">
                <span class="step-number">1</span>
                <i class="fa-solid fa-bus"></i>
                <p>Drivers Mark Boarding/Alighting</p>
            </div>
            <div class="step-arrow"><i class="fa-solid fa-arrow-right"></i></div>
            <div class="step">
                <span class="step-number">2</span>
                <i class="fa-solid fa-database"></i>
                <p>System Stores Attendance Logs</p>
            </div>
            <div class="step-arrow"><i class="fa-solid fa-arrow-right"></i></div>
            <div class="step">
                <span class="step-number">3</span>
                <i class="fa-solid fa-users"></i>
                <p>Parents View Their Records</p>
            </div>
            <div class="step-arrow"><i class="fa-solid fa-arrow-right"></i></div>
            <div class="step">
                <span class="step-number">4</span>
                <i class="fa-solid fa-shield-halved"></i>
                <p>Safety for Our Students</p>
            </div>
        </div>
    </section>

    <!-- BENEFITS FOOTER -->
    <section class="benefits">
        <div class="benefit"><i class="fa-solid fa-shield-halved"></i> Enhanced Student Safety</div>
        <div class="benefit"><i class="fa-solid fa-chart-line"></i> Real-Time Monitoring</div>
        <div class="benefit"><i class="fa-solid fa-handshake"></i> Better Communication</div>
        <div class="benefit"><i class="fa-solid fa-check-circle"></i> Reliable & Secure</div>
    </section>

    <!-- MAIN FOOTER -->
    <footer>
        <div class="footer-left">
            <i class="fa-solid fa-graduation-cap"></i> Online School Bus Attendance System
        </div>
        <div class="footer-center">
            <p>&copy; 2026. All Rights Reserved.</p>
        </div>
        <div class="footer-right">
            <span><i class="fa-solid fa-envelope"></i> theonestetegejo@gmail.com</span>
            <span><i class="fa-solid fa-phone"></i> +250 79 250 4808</span>
            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-youtube"></i>
            <i class="fa-brands fa-linkedin"></i>
            <span>Safe Journey, Bright Future</span>
        </div>
    </footer>

    <!-- Link to JavaScript -->
    <script src="../public/assets/js/main.js"></script>
</body>
</html>