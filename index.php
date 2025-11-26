<?php
// kurakani_landing_page.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="apple-touch-icon" sizes="180x180" href="./php/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="./php/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="./php/images/favicon-16x16.png">
    <link rel="manifest" href="./php/images/site.webmanifest">
    <title>Kurakani - Real-time Chat App</title>
    <style>
        /* General Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'Arial', sans-serif;
            color: #fff;
            background-color: #191A19; /* Dark base color */
            overflow-y: auto;
            scrollbar-width: none; 
        }

        body::-webkit-scrollbar {
            display: none; 
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        header {
            background: linear-gradient(135deg, #1E5128, #4E9F3D); /* Beautiful green gradient */
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 40px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            animation: fadeInDown 1s ease-in-out;
        }

        header .logo {
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #fff;
        }

        header nav {
            display: flex;
            gap: 25px;
        }

        header nav a {
            color: #fff;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 25px;
            transition: background-color 0.3s, color 0.3s;
        }

        header nav a:hover {
            background-color: #a9b685; /* Light green */
            color: #191A19;
        }

        header .download-btn {
            background-color: #a9b685; /* Light green */
            color: #191A19;
            padding: 14px 28px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
        }

        header .download-btn:hover {
            background-color: #1E5128; /* Darker green */
            transform: scale(1.05);
        }

        .hero {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            padding: 30px;
            animation: fadeInUp 1.5s ease-in-out;
            background: linear-gradient(135deg, #1E5128, #4E9F3D); /* Dark green gradient */
        }

        .hero h1 {
            font-size: 65px;
            margin-bottom: 25px;
            color: #fff;
            animation: slideInFromLeft 1.5s ease-in-out;
        }

        .hero p {
            font-size: 22px;
            margin-bottom: 35px;
            max-width: 650px;
            line-height: 1.6;
            color: #dcdcdc;
        }

        .hero .cta {
            background-color: #a9b685; /* Light green */
            color: #191A19;
            padding: 20px 50px;
            font-size: 22px;
            font-weight: 600;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            animation: bounce 2s infinite;
        }

        .hero .cta:hover {
            background-color: #1E5128; /* Darker green */
            transform: translateY(-4px);
        }

        .about {
            padding: 80px 20px;
            background-color: #191A19; /* Dark base color */
            text-align: center;
            margin-bottom: 40px;
            border-radius: 25px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .about h2 {
            font-size: 42px;
            color: #a9b685; /* Light green */
            margin-bottom: 30px;
        }

        .about .features {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 50px;
            margin-top: 35px;
        }

        .about .feature {
            background-color: #4E9F3D; /* Medium green */
            color: #191A19;
            padding: 35px;
            border-radius: 15px;
            max-width: 300px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease-in-out;
        }

        .about .feature:hover {
            transform: translateY(-12px);
        }

        .about .feature i {
            font-size: 50px;
            margin-bottom: 20px;
            color: #fff;
        }

        footer {
            background-color: #1E5128; /* Dark green */
            text-align: center;
            padding: 25px 0;
            position: relative;
            bottom: 0;
            width: 100%;
            animation: fadeInUp 1.5s ease-in-out;
            border-top-left-radius: 25px;
            border-top-right-radius: 25px;
        }

        footer p {
            color: #fff;
            font-size: 16px;
        }

        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInFromLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        /* Footer Styles */
        footer .footer-links {
            margin-top: 10px;
            font-size: 14px;
        }

        footer .footer-links a {
            color: #fff;
            text-decoration: none;
            margin: 0 12px;
            transition: color 0.3s;
        }

        footer .footer-links a:hover {
            color: #a9b685; /* Light green */
        }

        footer .social-media {
            margin-top: 15px;
        }

        footer .social-icon {
            color: #fff;
            font-size: 28px;
            margin: 0 15px;
            transition: color 0.3s;
        }

        footer .social-icon:hover {
            color: #a9b685; /* Light green */
        }
        /* Responsive */
        @media (max-width: 768px) {
    header {
        flex-direction: column;
        text-align: center;
        padding: 15px;
    }

    nav {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }

    .hero h1 {
        font-size: 32px;
    }

    .hero p {
        font-size: 16px;
    }

    .features {
        flex-direction: column;
        align-items: center;
    }

    .feature {
        max-width: 90%;
    }
}
    </style>
</head>
<body>

<header>
    <div class="logo">Kurakani</div>
    <nav>
        <a href="./login.php">Login</a>
        <a href="sign.php">Signup</a>
        <a href="https://play.google.com/store" target="_blank" class="download-btn">Download App (Coming Soon) </a>
    </nav>
</header>

<section class="hero">
    <h1>Welcome to Kurakani</h1>
    <p>Experience seamless real-time communication with Kurakani, the ultimate chat app designed for everyone. Fast, secure, and user-friendly.</p>
    <button class="cta" onclick="location.href='sign.php'">Get Started</button>
</section>

<section class="about">
    <h2>About Our App</h2>
    <div class="features">
        <div class="feature">
            <i class="fas fa-lock"></i>
            <h3>Private Conversations</h3>
            <p>Your conversations are private and protected, ensuring your data stays secure.</p>
        </div>
        <div class="feature">
            <i class="fas fa-user-friends"></i>
            <h3>Connect with Friends</h3>
            <p>Instantly connect and chat with your friends anywhere, anytime.</p>
        </div>
        <div class="feature">
            <i class="fas fa-rocket"></i>
            <h3>Fast and Reliable</h3>
            <p>Experience lightning-fast messaging with real-time updates.</p>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2025 Kurakani. All rights reserved.</p>
    <div class="footer-links">
        <a href="privacypolicy.php">Privacy Policy</a> |
        <a href="termsofservice.php">Terms of Service</a>
    </div>
    <div class="social-media">
        <a href="https://facebook.com/Tricky4youofficial" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i></a>
        <a href="https://instagram.com/hareeparajuli" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
        <a href="https://discord.gg/zf5jyCrQ3H" target="_blank" class="social-icon"><i class="fab fa-discord"></i></a>
    </div>
</footer>
</body>
</html>
