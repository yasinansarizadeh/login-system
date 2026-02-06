<?php
require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سیستم احراز هویت</title>
    <link rel="stylesheet" href="assets/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-glow:hover {
            box-shadow: 0 0 15px rgba(0, 123, 255, 0.5);
        }
    </style>
</head>
<body class="bg-dark text-light">
<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="row w-100 justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="glass-effect p-5 rounded-4 shadow-lg animate__animated animate__fadeIn">
                <h1 class="text-center mb-4 animate__animated animate__pulse animate__infinite animate__slower">🌐</h1>
                <h2 class="text-center mb-4">به سیستم ما خوش آمدید</h2>
                <div class="d-grid gap-3">
                    <a href="login.php"
                       class="btn btn-primary btn-lg btn-glow animate__animated animate__bounceIn animate__delay-1s">ورود</a>
                    <a href="register.php"
                       class="btn btn-outline-light btn-lg animate__animated animate__bounceIn animate__delay-2s">ثبت
                        نام</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>