<?php
ob_start();
include("include/class.digitalfueled.php");
error_reporting(1);
$digital_fueled = new DigitalFueledClass();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You For Your Submission</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #88b540; /* Indigo */
            --primary-hover: #e4f1cf8f;
            --bg-gradient-start: #F3F4F6;
            --bg-gradient-end: #E5E7EB;
            --success-green: #10B981;
            --text-main: #111827;
            --text-secondary: #4B5563;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background: linear-gradient(180deg, #ffffff 0%, #f3f4f6 100%);
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Main Content Wrapper - No Card Style */
        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            opacity: 0;
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Typography */
        h1 {
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 1.5rem;
            letter-spacing: -0.04em;
            line-height: 1.1;
        }

        p.message {
            color: var(--text-secondary);
            font-size: 1.25rem;
            line-height: 1.7;
            margin-bottom: 3rem;
            max-width: 600px;
            font-weight: 300;
        }

        /* Button Styling */
        .btn-home {
            background-color: var(--primary-color);
            border: none;
            padding: 16px 48px;
            border-radius: 50px; /* Pill shape for full page look */
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 25px -5px rgba(134, 229, 70, 0.4);
        }

        .btn-home:hover {
            background-color: var(--primary-hover);
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -10px rgba(134, 229, 70, 0.4);
            color: black;
            border: 1px solid #88b540;
        }

        /* Success Checkmark Animation CSS */
        .success-animation {
            margin-bottom: 2.5rem;
            transform: scale(1.2); /* Larger icon for full page */
        }

        .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: var(--success-green);
            stroke-miterlimit: 10;
            box-shadow: inset 0px 0px 0px var(--success-green);
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
            position: relative;
            margin: 0 auto;
        }

        .checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: var(--success-green);
            fill: #ECFDF5;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .checkmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }

        /* Keyframes */
        @keyframes stroke {
            100% { stroke-dashoffset: 0; }
        }

        @keyframes scale {
            0%, 100% { transform: none; }
            50% { transform: scale3d(1.1, 1.1, 1); }
        }

        @keyframes fill {
            100% { box-shadow: inset 0px 0px 0px 50px #ECFDF5; }
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Background Elements */
        .bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-image: radial-gradient(#E5E7EB 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: 0.5;
        }
    </style>
</head>
<body>

    <!-- Subtle Dot Pattern Background -->
    <div class="bg-pattern"></div>

    <div class="content-wrapper">
        <!-- Animated Checkmark Icon -->
        <div class="success-animation">
            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" />
                <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
            </svg>
        </div>

        <h1 class="display-3">Thank You</h1>
        
        <p class="message">
            Thanks for reaching out! We've sent a confirmation email to your inbox.
            We usually respond within 24 hours.
        </p>

        <div>
            <a href="https://academy.wwfindia.org/mcop6" class="btn btn-home">
                Return to Homepage
            </a>
        </div>
    </div>
</body>
</html>