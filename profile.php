<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | <?php echo $user_name; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #d4af37;
            --gold-light: #f4cf6a;
            --bg: #050505;
            --surface: #0a0a0a;
            --text: #ffffff;
            --muted: #888888;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            overflow: hidden;
        }

        .profile-container {
            background: var(--surface);
            padding: 60px;
            border-radius: 30px;
            border: 1px solid rgba(212, 168, 67, 0.2);
            text-align: center;
            box-shadow: 0 40px 100px rgba(0,0,0,0.8);
            transform: translateY(0);
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .user-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 800;
            color: #000;
        }

        h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 5px;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .username-tag {
            color: var(--muted);
            font-size: 16px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 30px;
            display: block;
        }

        .dashboard-content {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .welcome-msg {
            font-size: 18px;
            color: #ccc;
            line-height: 1.6;
        }

        .btn-home {
            margin-top: 40px;
            display: inline-block;
            background: linear-gradient(135deg, var(--gold), #996515);
            color: #000;
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 50px;
            font-weight: 700;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(212,168,67,0.4);
        }

        .logout-link {
            display: block;
            margin-top: 20px;
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
        }
        .logout-link:hover { color: var(--gold); }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="user-avatar"><?php echo strtoupper(substr($user_name, 0, 1)); ?></div>
        <h1>مرحباً، <?php echo $user_name; ?></h1>
        <span class="username-tag">@<?php echo $username; ?></span>
        
        <div class="dashboard-content">
            <p class="welcome-msg">مرحباً بك في صفحتك الخاصة في متجر القدس.<br>طلبك قيد المراجعة، يمكنك استكشاف جديدنا دائماً.</p>
        </div>

        <a href="index.php" class="btn-home">العودة للمتجر</a>
        <a href="index.php?logout=1" class="logout-link">تسجيل الخروج</a>
    </div>
</body>
</html>
