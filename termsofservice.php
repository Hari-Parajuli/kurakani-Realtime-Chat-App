<?php
// termsofservice.php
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
    <title>Terms of Service - Kurakani</title>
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
        /* General Responsive Styles */
@media (max-width: 1024px) {
    main {
        max-width: 90%;
        padding: 20px;
    }

    header {
        padding: 20px;
    }

    header .logo {
        font-size: 28px;
    }

    header nav {
        gap: 15px;
    }

    header nav a {
        padding: 10px 20px;
        font-size: 14px;
    }
}

@media (max-width: 768px) {
    header {
        flex-direction: column;
        text-align: center;
        padding: 15px;
    }

    header nav {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    header nav a {
        display: block;
        padding: 12px;
        font-size: 16px;
    }

    main h1 {
        font-size: 28px;
    }

    footer {
        padding: 20px;
    }
}

@media (max-width: 480px) {
    main {
        padding: 15px;
    }

    main h1 {
        font-size: 24px;
    }

    header .logo {
        font-size: 24px;
    }

    header nav a {
        font-size: 14px;
        padding: 10px;
    }

    footer .footer-links {
        flex-direction: column;
    }

    footer .social-icon {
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
    <h1>Terms of Service</h1>
    <p>These terms and conditions apply to the Kurakani - Real-time Chat App app (hereby referred to as "Application") for mobile devices that was created by Hari Parajuli (hereby referred to as "Service Provider") as a Free service.</p>

    <p>Upon downloading or utilizing the Application, you are automatically agreeing to the following terms. It is strongly advised that you thoroughly read and understand these terms prior to using the Application. Unauthorized copying, modification of the Application, any part of the Application, or our trademarks is strictly prohibited. Any attempts to extract the source code of the Application, translate the Application into other languages, or create derivative versions are not permitted. All trademarks, copyrights, database rights, and other intellectual property rights related to the Application remain the property of the Service Provider.</p>

    <p>The Service Provider is dedicated to ensuring that the Application is as beneficial and efficient as possible. As such, they reserve the right to modify the Application or charge for their services at any time and for any reason. The Service Provider assures you that any charges for the Application or its services will be clearly communicated to you.</p>

    <p>The Application stores and processes personal data that you have provided to the Service Provider in order to provide the Service. It is your responsibility to maintain the security of your phone and access to the Application. The Service Provider strongly advise against jailbreaking or rooting your phone, which involves removing software restrictions and limitations imposed by the official operating system of your device. Such actions could expose your phone to malware, viruses, malicious programs, compromise your phone's security features, and may result in the Application not functioning correctly or at all.</p>

    <h2>Third-Party Services</h2><br>
    <p>Please note that the Application utilizes third-party services that have their own Terms and Conditions. Below are the links to the Terms and Conditions of the third-party service providers used by the Application:</p>
    <ul>
        <li>Google Play Services</li><br>
    </ul>

    <h2>Internet and Data Usage</h2><br>
    <p>Please be aware that the Service Provider does not assume responsibility for certain aspects. Some functions of the Application require an active internet connection, which can be Wi-Fi or provided by your mobile network provider. The Service Provider cannot be held responsible if the Application does not function at full capacity due to lack of access to Wi-Fi or if you have exhausted your data allowance.</p>

    <p>If you are using the application outside of a Wi-Fi area, please be aware that your mobile network provider's agreement terms still apply. Consequently, you may incur charges from your mobile provider for data usage during the connection to the application, or other third-party charges. By using the application, you accept responsibility for any such charges, including roaming data charges if you use the application outside of your home territory (i.e., region or country) without disabling data roaming. If you are not the bill payer for the device on which you are using the application, they assume that you have obtained permission from the bill payer.</p>

    <h2>Service Provider Responsibility</h2><br>
    <p>Similarly, the Service Provider cannot always assume responsibility for your usage of the application.</p>

    <p>In terms of the Service Provider's responsibility for your use of the application, it is important to note that while they strive to ensure that it is updated and accurate at all times, they do rely on third parties to provide information to them so that they can make it available to you. The Service Provider accepts no liability for any loss, direct or indirect, that you experience as a result of relying entirely on this functionality of the application.</p>

    <h2>Updates and Termination</h2><br>
    <p>The Service Provider may wish to update the application at some point. The application is currently available as per the requirements for the operating system (and for any additional systems they decide to extend the availability of the application to) may change, and you will need to download the updates if you want to continue using the application. The Service Provider does not guarantee that it will always update the application so that it is relevant to you and/or compatible with the particular operating system version installed on your device. However, you agree to always accept updates to the application when offered to you. The Service Provider may also wish to cease providing the application and may terminate its use at any time without providing termination notice to you. Unless they inform you otherwise, upon any termination, (a) the rights and licenses granted to you in these terms will end; (b) you must cease using the application, and (if necessary) delete it from your device.</p>

    <h2>Changes to These Terms and Conditions</h2><br>
    <p>The Service Provider may periodically update their Terms and Conditions. Therefore, you are advised to review this page regularly for any changes. The Service Provider will notify you of any changes by posting the new Terms and Conditions on this page.</p>

    <p>These terms and conditions are effective as of 2025-01-17.</p>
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
