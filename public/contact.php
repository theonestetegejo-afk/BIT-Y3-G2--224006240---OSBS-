<?php require_once '../app/Helpers/security.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - School Bus System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Specific styles for the Contact Page */
        .contact-wrapper {
            max-width: 1000px;
            margin: 60px auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: flex;
            overflow: hidden;
        }

        /* Left Side: Contact Info */
        .contact-info {
            flex: 1;
            background: linear-gradient(135deg, #0b3d91, #1565c0);
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .contact-info h2 {
            font-size: 28px;
            margin-bottom: 15px;
        }

        .contact-info p {
            font-size: 14px;
            margin-bottom: 30px;
            opacity: 0.9;
            line-height: 1.6;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            font-size: 15px;
        }

        .info-item i {
            font-size: 20px;
            margin-right: 15px;
            background: rgba(255,255,255,0.1);
            padding: 12px;
            border-radius: 50%;
            width: 45px;
            text-align: center;
        }

        /* Right Side: Message Form */
        .contact-form-container {
            flex: 1.2;
            padding: 50px 40px;
            background: #ffffff;
        }

        .contact-form-container h2 {
            color: #0b3d91;
            margin-bottom: 25px;
            font-size: 24px;
        }

        .contact-form .form-group {
            margin-bottom: 20px;
        }

        .contact-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #444;
            font-size: 14px;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: 0.3s;
            background: #f9f9f9;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: #1565c0;
            background: #fff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.1);
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 120px;
        }

        .contact-form .btn-submit {
            background: #0b3d91;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .contact-form .btn-submit:hover {
            background: #1565c0;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .contact-wrapper {
                flex-direction: column;
                margin: 20px;
            }
            .contact-info, .contact-form-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER (Reused from homepage) -->
    <header>
        <div class="logo-container">
            <div class="logo-icon"><i class="fa-solid fa-bus"></i></div>
            <div class="logo-text">
                <h1>Online School Bus<br>Attendance System</h1>
                <p>Safe Ride • Smart Monitor • Better Tomorrow</p>
            </div>
        </div>
        <nav>
            <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
            <a href="about.php"><i class="fa-solid fa-circle-info"></i> About</a>
            <a href="features.php"><i class="fa-solid fa-star"></i> Features</a>
            <a href="contact.php" class="active"><i class="fa-solid fa-envelope"></i> Contact</a>
        </nav>
        <div class="header-buttons">
            <a href="login.php" class="btn-login"><i class="fa-solid fa-user"></i> Login</a>
            <a href="register.php" class="btn-register"><i class="fa-solid fa-user-plus"></i> Register</a>
        </div>
    </header>

    <!-- CONTACT SECTION -->
    <div class="contact-wrapper">
        <!-- Left Side: Info -->
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <p>Have questions about the school bus attendance system? Need support for your school? We are here to help. Reach out to us through any of the channels below.</p>
            
            <div class="info-item">
                <i class="fa-solid fa-envelope"></i>
                <span>theonestetegejo@gmail.com</span>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-phone"></i>
                <span>+250 79 250 4808</span>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-location-dot"></i>
                <span>Bugesera, Rwanda</span>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-clock"></i>
                <span>Mon - Fri: 8:00 AM - 5:00 PM</span>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="contact-form-container">
            <h2>Send Us a Message</h2>
            <form class="contact-form" id="contactForm">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="Enter your email address" required>
                </div>
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" placeholder="What is this regarding?" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" placeholder="Type your message here..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>

    <script>
        // Simple frontend handling for the contact form
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent actual submission for this demo
            
            // Get the button and change text temporarily
            const btn = this.querySelector('.btn-submit');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
            btn.style.opacity = '0.7';
            btn.disabled = true;

            // Simulate network request
            setTimeout(() => {
                alert('Thank you! Your message has been sent successfully. We will get back to you soon.');
                this.reset(); // Clear the form
                
                // Reset button
                btn.innerHTML = originalText;
                btn.style.opacity = '1';
                btn.disabled = false;
            }, 1000);
        });
    </script>
</body>
</html>