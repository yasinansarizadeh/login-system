<?php require_once 'includes/config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد</title>
    <link rel="stylesheet" href="assets/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }
        .welcome-text {
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradient 3s ease infinite;
        }
        @keyframes gradient {
            0%, 100% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
        }
    </style>
</head>
<body class="bg-dark text-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark glass-effect">
    <div class="container">
        <a class="navbar-brand" href="#">Dashboard</a>
        <div class="navbar-nav">
            <span class="nav-item nav-link">👤 <?php echo htmlspecialchars($username); ?></span>
            <a class="nav-item nav-link" href="logout.php">خروج</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="glass-card p-5 rounded-4 text-center mb-5">
                <h1 class="welcome-text display-4 mb-3">🎉 خوش آمدید!</h1>
                <p class="lead">شما با موفقیت وارد سیستم شدید</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass-card p-4 rounded-4 h-100 animate__animated animate__fadeInLeft">
                <div class="text-center mb-3">📊</div>
                <h4>آمار کاربری</h4>
                <p>اطلاعات حساب کاربری شما در این بخش نمایش داده می‌شود</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass-card p-4 rounded-4 h-100 animate__animated animate__fadeInUp">
                <div class="text-center mb-3">⚙️</div>
                <h4>تنظیمات</h4>
                <p>تنظیمات پنل کاربری خود را در این بخش مدیریت کنید</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass-card p-4 rounded-4 h-100 animate__animated animate__fadeInRight">
                <div class="text-center mb-3">🔒</div>
                <h4>امنیت</h4>
                <p>تنظیمات امنیتی و رمز عبور خود را به روزرسانی کنید</p>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.glass-card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.2}s`;
        });
    });
</script>
</body>
</html>