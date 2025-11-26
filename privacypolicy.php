<?php
// privacypolicy.php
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
    <title>Privacy Policy - Kurakani</title>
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
            background: linear-gradient(135deg, #1E5128, #4E9F3D); /* Beautiful green gradient */
            overflow-y: auto;
            scrollbar-width: none; 
        }
        main {
            max-width: 800px;
            margin: 50px auto;
            background-color: rgba(30, 81, 40, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(29, 28, 28, 0.2);
        }

        main h1 {
            font-size: 32px;
            margin-bottom: 20px;
            color: #4E9F3D;
            text-align: center;
        }

        main p {
            color:rgb(208, 222, 170);
            margin-bottom: 15px;
            text-align: justify;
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
        /* Responsive Page */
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

    .download-btn {
        width: 100%;
        text-align: center;
        margin-top: 10px;
    }

    main {
        width: 90%;
        margin: 30px auto;
        padding: 20px;
    }

    main h1 {
        font-size: 28px;
    }

    main p, main ul {
        font-size: 16px;
    }

    ul {
        padding-left: 20px;
    }

    footer {
        padding: 20px 10px;
        text-align: center;
    }

    .footer-links {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .social-media {
        margin-top: 10px;
    }

    .social-icon {
        font-size: 24px;
        margin: 0 10px;
    }
}
    </style>
</head>
<body>

<header>
    <div class="logo">Kurakani</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="./login.php">Login</a>
        <a href="sign.php">Signup</a>
        <a href="https://play.google.com/store" target="_blank" class="download-btn">Download App</a>
    </nav>
</header>

<main>
    <h1>Privacy Policy</h1>
    <p>This privacy policy applies to the Kurakani - Real-time Chat App app (hereby referred to as "Application") for mobile devices that was created by Hari Parajuli (hereby referred to as "Service Provider") as a Free service. This service is intended for use "AS IS".</p>

    <h2>Information Collection and Use</h2><br>
    <p>The Application collects information when you download and use it. This information may include information such as:</p>
    <ul>
        <li>Your device's Internet Protocol address (e.g. IP address)</li>
        <li>The pages of the Application that you visit, the time and date of your visit, the time spent on those pages</li>
        <li>The time spent on the Application</li>
        <li>The operating system you use on your mobile device</li>
    </ul><br>

    <p>The Application does not gather precise information about the location of your device.</p>

    <p>The Service Provider may use the information you provided to contact you from time to time to provide you with important information, required notices and marketing promotions.</p>

    <p>For a better experience, while using the Application, the Service Provider may require you to provide us with certain personally identifiable information, including but not limited to Email, Image. The information that the Service Provider request will be retained by them and used as described in this privacy policy.</p>

    <h2>Third Party Access</h2><br>
    <p>Only aggregated, anonymized data is periodically transmitted to external services to aid the Service Provider in improving the Application and their service. The Service Provider may share your information with third parties in the ways that are described in this privacy statement.</p>

    <p>Please note that the Application utilizes third-party services that have their own Privacy Policy about handling data. Below are the links to the Privacy Policy of the third-party service providers used by the Application:</p>
    <ul>
        <li>Google Play Services</li>
    </ul><br>

    <p>The Service Provider may disclose User Provided and Automatically Collected Information:</p>
    <ul>
        <li>as required by law, such as to comply with a subpoena, or similar legal process;</li>
        <li>when they believe in good faith that disclosure is necessary to protect their rights, protect your safety or the safety of others, investigate fraud, or respond to a government request;</li>
        <li>with their trusted services providers who work on their behalf, do not have an independent use of the information we disclose to them, and have agreed to adhere to the rules set forth in this privacy statement.</li>
    </ul><br>

    <h2>Opt-Out Rights</h2><br>
    <p>You can stop all collection of information by the Application easily by uninstalling it. You may use the standard uninstall processes as may be available as part of your mobile device or via the mobile application marketplace or network.</p>

    <h2>Data Retention Policy</h2><br>
    <p>The Service Provider will retain User Provided data for as long as you use the Application and for a reasonable time thereafter. If you'd like them to delete User Provided Data that you have provided via the Application, please contact them at hariparajulillc@gmail.com and they will respond in a reasonable time.</p>

    <h2>Children</h2><br>
    <p>The Service Provider does not use the Application to knowingly solicit data from or market to children under the age of 13.</p>

    <p>The Application does not address anyone under the age of 13. The Service Provider does not knowingly collect personally identifiable information from children under 13 years of age. In the case the Service Provider discover that a child under 13 has provided personal information, the Service Provider will immediately delete this from their servers. If you are a parent or guardian and you are aware that your child has provided us with personal information, please contact the Service Provider (hariparajulillc@gmail.com) so that they will be able to take the necessary actions.</p>

    <h2>Security</h2><br>
    <p>The Service Provider is concerned about safeguarding the confidentiality of your information. The Service Provider provides physical, electronic, and procedural safeguards to protect information the Service Provider processes and maintains.</p>

    <h2>Changes</h2><br>
    <p>This Privacy Policy may be updated from time to time for any reason. The Service Provider will notify you of any changes to the Privacy Policy by updating this page with the new Privacy Policy. You are advised to consult this Privacy Policy regularly for any changes, as continued use is deemed approval of all changes.</p>

    <p>This privacy policy is effective as of 2025-01-17.</p>

    <h2>Your Consent</h2><br>
    <p>By using the Application, you are consenting to the processing of your information as set forth in this Privacy Policy now and as amended by us.</p>

    <h2>Contact Us</h2><br>
    <p>If you have any questions regarding privacy while using the Application, or have questions about the practices, please contact the Service Provider via email at hariparajulillc@gmail.com.</p>
</main>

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
