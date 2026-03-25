<?php
session_start();

// Database configuration
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "clothing_site";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    // Silently fail or log error in production
}

// Handle Logout
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php");
    exit();
}

$error_msg = "";
$success_msg = "";

// Handle Login
if(isset($_POST['login_submit'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['username'] = $user['username'];
            header("Location: profile.php"); // Redirect to their own page
            exit();
        } else {
            $error_msg = "Wrong password!";
        }
    } else {
        $error_msg = "Username not found!";
    }
}

// Handle Signup
if(isset($_POST['signup_submit'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check_user = "SELECT id FROM users WHERE username='$username' OR email='$email'";
    $check_res = $conn->query($check_user);

    if($check_res->num_rows > 0){
        $error_msg = "Username or Email already registered!";
    } else {
        $sql = "INSERT INTO users (name, username, email, password) VALUES ('$name', '$username', '$email', '$password')";
        if($conn->query($sql)){
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['user_name'] = $name;
            $_SESSION['username'] = $username;
            header("Location: profile.php"); // Open their own page
            exit();
        } else {
            $error_msg = "Registration failed!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Al-Quds Clothing – Luxury Fashion & Bespoke Tailoring</title>
  <meta name="description" content="اكتشف مجموعة القدس للملابس الحصرية 2026 – تيشيرتات، هوديز وجاكيتات بريميوم. اطلب عبر واتساب للتوصيل السريع." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;900&display=swap" rel="stylesheet" />
  <script src="https://accounts.google.com/gsi/client" async defer></script>

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --gold:        #d4af37;
      --gold-light:  #f4cf6a;
      --gold-dark:   #996515;
      --navy:        #0a1128;
      --navy-dark:   #050a14;
      --bg:          #050505;
      --surface:     #0a0a0a;
      --surface2:    #121212;
      --surface3:    #1a1a1a;
      --text:        #ffffff;
      --muted:       #888888;
      --green:       #c5a059;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Outfit', Arial, sans-serif;
      background: var(--bg);
      color: var(--text);
      overflow-x: hidden;
    }

    /* ══════════════════════════════
       NAV
    ══════════════════════════════ */
    nav {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 200;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 40px;
      background: rgba(9,9,9,0.88);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(212,168,67,0.12);
      transition: padding 0.3s;
    }

    nav.scrolled { padding: 10px 40px; }

    .nav-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
    }
    .nav-logo img {
      height: 50px;
      width: auto;
    }
    .nav-logo-text {
      font-size: 24px;
      font-weight: 800;
      letter-spacing: 2px;
      text-transform: uppercase;
      background: linear-gradient(135deg, var(--gold), var(--gold-light));
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .nav-center {
      display: flex;
      gap: 36px;
      list-style: none;
    }

    .nav-center a {
      color: #bbb;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      transition: color 0.25s;
    }

    .nav-center a:hover { color: var(--gold); }

    .nav-right { display: flex; align-items: center; gap: 14px; }

    .cart-btn {
      position: relative;
      background: linear-gradient(135deg, var(--gold), var(--gold-dark));
      color: #111;
      border: none;
      padding: 10px 22px;
      border-radius: 50px;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      letter-spacing: 1px;
      transition: transform 0.2s, box-shadow 0.2s;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .cart-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(212,168,67,0.35);
    }

    .cart-count {
      background: #111;
      color: var(--gold);
      font-size: 11px;
      font-weight: 800;
      width: 20px; height: 20px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      line-height: 1;
    }

    /* hamburger */
    .hamburger {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      background: none;
      border: none;
      padding: 4px;
    }

    .hamburger span {
      display: block;
      width: 24px; height: 2px;
      background: var(--gold);
      border-radius: 2px;
      transition: all 0.3s;
    }

    /* ── LANGUAGE & LOGIN ── */
    #languageSelect {
      background: var(--surface2);
      color: var(--text);
      border: 1px solid rgba(255,255,255,0.1);
      padding: 8px 12px;
      border-radius: 50px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      outline: none;
      transition: border-color 0.3s;
    }
    #languageSelect:hover { border-color: var(--gold); }

    .nav-login-btn {
      background: var(--surface3);
      color: var(--gold);
      border: 1px solid var(--gold-dark);
      padding: 10px 22px;
      border-radius: 50px;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      transition: all 0.2s;
    }
    .nav-login-btn:hover {
      background: var(--gold);
      color: #111;
      box-shadow: 0 8px 20px rgba(212,168,67,0.3);
    }

    /* Login Popup */
    #loginPopup {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.85);
      backdrop-filter: blur(15px);
      z-index: 10000;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .login-container {
      background: var(--surface);
      width: 100%;
      max-width: 400px;
      padding: 40px;
      border-radius: 24px;
      border: 1px solid rgba(212,168,67,0.2);
      box-shadow: 0 40px 100px rgba(0,0,0,0.8);
      position: relative;
    }

    .login-container h2 {
      margin-bottom: 24px;
      font-size: 24px;
      font-weight: 900;
      text-align: center;
      background: linear-gradient(135deg, var(--gold), var(--gold-light));
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .login-container input {
      width: 100%;
      background: var(--surface2);
      border: 1px solid rgba(255,255,255,0.08);
      color: white;
      padding: 14px 20px;
      border-radius: 12px;
      margin-bottom: 16px;
      outline: none;
      font-size: 15px;
    }

    .login-container input:focus { border-color: var(--gold); }

    .login-actions {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .btn-login {
      background: linear-gradient(135deg, var(--gold), var(--gold-dark));
      color: #111;
      border: none;
      padding: 14px;
      border-radius: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: transform 0.2s;
    }

    .btn-signup {
      background: transparent;
      color: #ccc;
      border: 1px solid rgba(255,255,255,0.1);
      padding: 14px;
      border-radius: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
    }
    .btn-signup:hover { border-color: var(--gold); color: var(--gold); }

    .login-message {
      color: #e05c5c;
      font-size: 13px;
      text-align: center;
      margin-top: 14px;
      min-height: 1.2em;
    }

    .close-login {
      position: absolute;
      top: 20px; right: 20px;
      background: none; border: none; color: #555; font-size: 24px; cursor: pointer;
    }
    .close-login:hover { color: white; }

    /* mobile nav drawer */
    .mobile-nav {
      display: none;
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(9,9,9,0.97);
      z-index: 190;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 36px;
      opacity: 0;
      transition: opacity 0.3s;
    }

    .mobile-nav.open { display: flex; opacity: 1; }

    .mobile-nav a {
      color: #ccc;
      text-decoration: none;
      font-size: 26px;
      font-weight: 700;
      letter-spacing: 3px;
      text-transform: uppercase;
      transition: color 0.2s;
    }

    .mobile-nav a:hover { color: var(--gold); }

    .mobile-nav-close {
      position: absolute;
      top: 24px; right: 28px;
      background: none; border: none;
      color: var(--gold);
      font-size: 28px;
      cursor: pointer;
    }

    /* ══════════════════════════════
       HERO
    ══════════════════════════════ */
    .hero {
      position: relative;
      height: 100vh;
      min-height: 620px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      overflow: hidden;
    }

    .hero-bg {
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at center, var(--navy) 0%, var(--bg) 100%);
      filter: brightness(0.6);
    }
    .hero-visuals {
      position: absolute;
      inset: 0;
      background: url("https://images.unsplash.com/photo-1594932224011-80106759cfa3?w=1800&auto=format&fit=crop") center/cover no-repeat;
      opacity: 0.3;
      transition: transform 10s ease;
      filter: grayscale(1) contrast(1.2);
    }
    .hero:hover .hero-visuals { transform: scale(1.1); }

    .hero:hover .hero-bg { transform: scale(1.0); }

    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, transparent 0%, rgba(5,5,5,0.9) 100%);
    }

    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 820px;
      padding: 20px;
    }

    .hero-tag {
      display: inline-block;
      font-size: 11px;
      letter-spacing: 4px;
      text-transform: uppercase;
      color: var(--gold);
      border: 1px solid var(--gold-dark);
      padding: 6px 20px;
      border-radius: 50px;
      margin-bottom: 30px;
      animation: fadeUp 0.8s ease both;
    }

    .hero h1 {
      font-size: clamp(44px, 9vw, 96px);
      font-weight: 900;
      line-height: 1.0;
      letter-spacing: -3px;
      animation: fadeUp 0.9s 0.15s ease both;
    }

    .hero h1 .gold-text {
      background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 50%, var(--gold) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      background-size: 200% auto;
      animation: shimmer 3s linear infinite;
    }

    .hero-sub {
      margin-top: 20px;
      font-size: 18px;
      color: #999;
      font-weight: 300;
      letter-spacing: 1px;
      animation: fadeUp 0.9s 0.3s ease both;
    }

    .hero-btns {
      display: flex;
      gap: 16px;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 38px;
      animation: fadeUp 0.9s 0.45s ease both;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--gold), var(--gold-dark));
      color: #111;
      border: none;
      padding: 16px 38px;
      border-radius: 50px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      letter-spacing: 1px;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 14px 36px rgba(212,168,67,0.45);
    }

    .btn-outline {
      background: transparent;
      color: #ddd;
      border: 1px solid rgba(255,255,255,0.25);
      padding: 16px 38px;
      border-radius: 50px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      letter-spacing: 1px;
      transition: background 0.3s, border-color 0.3s;
    }

    .btn-outline:hover {
      background: rgba(255,255,255,0.07);
      border-color: var(--gold);
      color: var(--gold);
    }

    .scroll-hint {
      position: absolute;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      color: var(--muted);
      font-size: 10px;
      letter-spacing: 3px;
      text-transform: uppercase;
      animation: bounce 2.5s infinite;
    }

    .scroll-hint::after {
      content: '';
      width: 1px; height: 44px;
      background: linear-gradient(to bottom, var(--gold), transparent);
    }

    /* ══════════════════════════════
       STATS BAR
    ══════════════════════════════ */
    .stats-bar {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 0;
      background: var(--surface);
      border-top: 1px solid rgba(212,168,67,0.1);
      border-bottom: 1px solid rgba(212,168,67,0.1);
    }

    .stat-item {
      padding: 28px 48px;
      text-align: center;
      border-right: 1px solid rgba(255,255,255,0.06);
      flex: 1;
      min-width: 160px;
    }

    .stat-item:last-child { border-right: none; }

    .stat-num {
      font-size: 32px;
      font-weight: 900;
      background: linear-gradient(135deg, var(--gold), var(--gold-light));
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .stat-label {
      font-size: 12px;
      color: var(--muted);
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-top: 4px;
    }

    /* ══════════════════════════════
       COLLECTION / FILTER
    ══════════════════════════════ */
    .section-title {
      text-align: center;
      padding: 80px 20px 20px;
    }

    .eyebrow {
      font-size: 11px;
      letter-spacing: 4px;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 14px;
    }

    .section-title h2 {
      font-size: clamp(30px, 5vw, 50px);
      font-weight: 900;
      letter-spacing: -1.5px;
    }

    .section-title p {
      color: var(--muted);
      margin-top: 10px;
      font-size: 16px;
      font-weight: 300;
    }

    /* search bar */
    .search-wrap {
      display: flex;
      justify-content: center;
      margin: 36px 20px 0;
    }

    .search-box {
      position: relative;
      width: 100%;
      max-width: 480px;
    }

    .search-box input {
      width: 100%;
      background: var(--surface2);
      border: 1px solid rgba(255,255,255,0.08);
      color: var(--text);
      padding: 14px 24px 14px 48px;
      border-radius: 50px;
      font-size: 15px;
      font-family: 'Outfit', sans-serif;
      font-weight: 500;
      letter-spacing: 0.5px;
      outline: none;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .search-box input::placeholder {
      color: #555;
      font-weight: 400;
    }

    .search-box input:focus {
      border-color: var(--gold-dark);
      box-shadow: 0 0 0 3px rgba(212,168,67,0.12);
    }

    .search-icon {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 18px;
      color: var(--muted);
      pointer-events: none;
    }

    /* filter tabs */
    .filter-tabs {
      display: flex;
      justify-content: center;
      gap: 10px;
      flex-wrap: wrap;
      margin: 20px 20px 16px;
    }

    .filter-tab {
      background: var(--surface2);
      border: 1px solid rgba(255,255,255,0.08);
      color: #aaa;
      padding: 10px 26px;
      border-radius: 50px;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
      cursor: pointer;
      transition: all 0.25s;
    }

    .filter-tab:hover {
      border-color: var(--gold-dark);
      color: var(--gold);
    }

    .filter-tab.active {
      background: linear-gradient(135deg, var(--gold), var(--gold-dark));
      color: #111;
      border-color: transparent;
    }

    /* ══════════════════════════════
       PRODUCT GRID
    ══════════════════════════════ */
    .products {
      padding: 16px 30px 80px;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 28px;
    }

    .card {
      background: var(--surface2);
      width: 270px;
      border-radius: 20px;
      overflow: hidden;
      border: 1px solid rgba(255,255,255,0.06);
      transition: transform 0.35s, box-shadow 0.35s, border-color 0.35s, opacity 0.4s;
      cursor: pointer;
      position: relative;
    }

    .card.hidden {
      display: none;
    }

    .card:hover {
      transform: translateY(-12px);
      box-shadow: 0 28px 70px rgba(0,0,0,0.55), 0 0 0 1px var(--gold-dark);
      border-color: var(--gold-dark);
    }

    .card-img-wrap {
      position: relative;
      overflow: hidden;
      height: 310px;
    }

    .card img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform 0.55s;
    }

    .card:hover img { transform: scale(1.08); }

    .card-badge {
      position: absolute;
      top: 14px; left: 14px;
      background: var(--gold);
      color: #111;
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 1.5px;
      padding: 5px 12px;
      border-radius: 50px;
      text-transform: uppercase;
    }

    .card-badge.new-badge { background: #4caf7d; color: #fff; }
    .card-badge.sale-badge { background: #e05c5c; color: #fff; }

    .card-overlay {
      position: absolute;
      bottom: 0; left: 0; right: 0;
      padding: 16px;
      background: linear-gradient(to top, rgba(0,0,0,0.75), transparent);
      opacity: 0;
      transition: opacity 0.3s;
      display: flex;
      justify-content: center;
      gap: 10px;
    }

    .card:hover .card-overlay { opacity: 1; }

    .quick-view-btn {
      background: rgba(255,255,255,0.15);
      backdrop-filter: blur(12px);
      color: white;
      border: 1px solid rgba(255,255,255,0.3);
      padding: 9px 24px;
      border-radius: 50px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      letter-spacing: 1px;
      transition: background 0.2s;
    }

    .quick-view-btn:hover { background: rgba(255,255,255,0.25); }

    /* ══════════════════════════════
       LIGHTBOX
    ══════════════════════════════ */
    .lightbox {
      position: fixed;
      inset: 0;
      z-index: 500;
      background: rgba(0,0,0,0.88);
      backdrop-filter: blur(16px);
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.35s;
    }

    .lightbox.open {
      opacity: 1;
      pointer-events: all;
    }

    .lightbox-inner {
      position: relative;
      max-width: 90vw;
      max-height: 85vh;
      transform: scale(0.85);
      transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .lightbox.open .lightbox-inner {
      transform: scale(1);
    }

    .lightbox-inner img {
      max-width: 90vw;
      max-height: 80vh;
      border-radius: 20px;
      object-fit: contain;
      box-shadow: 0 32px 80px rgba(0,0,0,0.6);
      border: 1px solid rgba(212,168,67,0.2);
    }

    .lightbox-name {
      text-align: center;
      margin-top: 16px;
      font-size: 18px;
      font-weight: 700;
      color: var(--gold);
      letter-spacing: 1px;
    }

    .lightbox-close {
      position: absolute;
      top: -48px;
      right: 0;
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.2);
      color: white;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      cursor: pointer;
      transition: background 0.2s, border-color 0.2s;
    }

    .lightbox-close:hover {
      background: rgba(212,168,67,0.2);
      border-color: var(--gold-dark);
      color: var(--gold);
    }

    .card-body { padding: 20px 22px 24px; }

    .card-body h3 {
      font-size: 17px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .card-category-tag {
      font-size: 11px;
      color: var(--gold);
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 12px;
    }

    .card-meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 14px;
    }

    .price {
      font-size: 22px;
      font-weight: 900;
      background: linear-gradient(135deg, var(--gold), var(--gold-light));
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .price .old-price {
      font-size: 14px;
      font-weight: 500;
      color: var(--muted);
      -webkit-text-fill-color: var(--muted);
      text-decoration: line-through;
      margin-right: 6px;
    }

    .rating {
      color: var(--gold);
      font-size: 13px;
      letter-spacing: 1px;
    }

    /* size picker */
    .sizes {
      display: flex;
      gap: 6px;
      margin-bottom: 16px;
    }

    .size-chip {
      background: var(--surface3);
      border: 1px solid rgba(255,255,255,0.1);
      color: #aaa;
      font-size: 11px;
      font-weight: 600;
      padding: 5px 10px;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.2s;
      user-select: none;
    }

    .size-chip:hover, .size-chip.active {
      background: var(--gold);
      color: #111;
      border-color: var(--gold);
    }

    .btn-buy {
      display: block;
      width: 100%;
      background: linear-gradient(135deg, var(--gold), var(--gold-dark));
      color: #111;
      border: none;
      padding: 13px;
      border-radius: 12px;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      letter-spacing: 1px;
      text-transform: uppercase;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-buy:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(212,168,67,0.4);
    }

    /* ══════════════════════════════
       PROMO BANNER
    ══════════════════════════════ */
    .promo-banner {
      margin: 0 30px 70px;
      border-radius: 24px;
      background: linear-gradient(135deg, #14100000, #1e1800, #14100000 100%);
      border: 1px solid rgba(212,168,67,0.22);
      padding: 60px 40px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .promo-banner::before {
      content: '';
      position: absolute;
      top: -60%; left: -40%;
      width: 180%; height: 200%;
      background: radial-gradient(ellipse at center, rgba(212,168,67,0.07) 0%, transparent 65%);
      pointer-events: none;
    }

    .promo-banner h2 {
      font-size: clamp(26px, 4vw, 44px);
      font-weight: 900;
      letter-spacing: -1px;
    }

    .promo-banner h2 span {
      background: linear-gradient(135deg, var(--gold), var(--gold-light));
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .promo-banner p {
      color: #999;
      margin: 16px auto 32px;
      font-size: 16px;
      max-width: 520px;
    }

    /* ══════════════════════════════
       CART DRAWER
    ══════════════════════════════ */
    .cart-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.65);
      z-index: 300;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s;
    }

    .cart-overlay.open { opacity: 1; pointer-events: all; }

    .cart-drawer {
      position: fixed;
      top: 0; right: -420px;
      width: 400px;
      max-width: 100vw;
      height: 100vh;
      background: var(--surface);
      z-index: 310;
      display: flex;
      flex-direction: column;
      transition: right 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
      border-left: 1px solid rgba(212,168,67,0.12);
    }

    .cart-drawer.open { right: 0; }

    .cart-header {
      padding: 24px 24px 20px;
      border-bottom: 1px solid rgba(255,255,255,0.07);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .cart-header h3 {
      font-size: 20px;
      font-weight: 800;
      letter-spacing: 1px;
    }

    .cart-close {
      background: var(--surface2);
      border: 1px solid rgba(255,255,255,0.1);
      color: #aaa;
      width: 36px; height: 36px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px;
      cursor: pointer;
      transition: color 0.2s, border-color 0.2s;
    }

    .cart-close:hover { color: var(--gold); border-color: var(--gold-dark); }

    .cart-items {
      flex: 1;
      overflow-y: auto;
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .cart-empty {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100%;
      gap: 14px;
      color: var(--muted);
    }

    .cart-empty .empty-icon { font-size: 52px; }
    .cart-empty p { font-size: 15px; }

    .cart-item {
      display: flex;
      gap: 14px;
      background: var(--surface2);
      border-radius: 14px;
      padding: 14px;
      border: 1px solid rgba(255,255,255,0.05);
    }

    .cart-item img {
      width: 70px; height: 70px;
      object-fit: cover;
      border-radius: 10px;
    }

    .cart-item-info { flex: 1; }

    .cart-item-info h4 {
      font-size: 14px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .cart-item-size {
      font-size: 11px;
      color: var(--muted);
      letter-spacing: 1px;
      margin-bottom: 8px;
    }

    .cart-item-bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .cart-item-price {
      font-size: 16px;
      font-weight: 800;
      color: var(--gold);
    }

    .cart-item-remove {
      background: none;
      border: none;
      color: #555;
      font-size: 18px;
      cursor: pointer;
      transition: color 0.2s;
    }

    .cart-item-remove:hover { color: #e05c5c; }

    .cart-footer {
      padding: 20px 24px 28px;
      border-top: 1px solid rgba(255,255,255,0.07);
    }

    .cart-total {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .cart-total span { font-size: 15px; color: var(--muted); }

    .cart-total strong {
      font-size: 24px;
      font-weight: 900;
      background: linear-gradient(135deg, var(--gold), var(--gold-light));
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .btn-whatsapp-order {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      width: 100%;
      background: linear-gradient(135deg, #25D366, #1a9e4a);
      color: white;
      border: none;
      padding: 15px;
      border-radius: 14px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      letter-spacing: 1px;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-whatsapp-order:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 32px rgba(37,211,102,0.35);
    }

    .btn-vodafone-cash {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      width: 100%;
      background: linear-gradient(135deg, #e60000, #c40000);
      color: white;
      border: none;
      padding: 15px;
      border-radius: 14px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      letter-spacing: 1px;
      transition: transform 0.2s, box-shadow 0.2s;
      margin-top: 10px;
    }

    .btn-vodafone-cash:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 32px rgba(230,0,0,0.3);
    }

    /* ── FEEDBACK SYSTEM ── */
    #feedbackBtn {
      position: fixed;
      bottom: 30px;
      left: 30px;
      background: linear-gradient(135deg, var(--gold), var(--gold-dark));
      color: #111;
      width: 60px; height: 60px;
      border: none;
      border-radius: 50%;
      cursor: pointer;
      font-weight: 800;
      z-index: 1500;
      box-shadow: 0 8px 32px rgba(212,168,67,0.3);
      display: flex; align-items: center; justify-content: center;
      font-size: 24px;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    #feedbackBtn:hover {
      transform: scale(1.1) translateY(-5px);
      box-shadow: 0 12px 44px rgba(212,168,67,0.5);
    }

    #feedbackPopup {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.85);
      backdrop-filter: blur(15px);
      z-index: 10000;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .feedback-content {
      background: var(--surface);
      width: 100%;
      max-width: 500px;
      max-height: 80vh;
      border-radius: 24px;
      border: 1px solid rgba(212,168,67,0.2);
      display: flex;
      flex-direction: column;
      overflow: hidden;
      box-shadow: 0 40px 100px rgba(0,0,0,0.8);
    }

    .feedback-header {
      padding: 24px;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      display: flex; justify-content: space-between; align-items: center;
    }

    .feedback-header h2 { font-size: 20px; color: var(--gold); }

    .reviews-list {
      flex: 1;
      overflow-y: auto;
      padding: 20px;
      display: flex; flex-direction: column; gap: 12px;
    }

    .review-item {
      background: var(--surface2);
      padding: 16px;
      border-radius: 16px;
      border: 1px solid rgba(255,255,255,0.05);
    }

    .review-item strong { color: var(--gold); display: block; margin-bottom: 6px; font-size: 13px; }
    .review-item p { font-size: 15px; color: #ccc; line-height: 1.5; }

    .feedback-footer {
      padding: 24px;
      background: var(--surface2);
      border-top: 1px solid rgba(255,255,255,0.08);
    }

    .feedback-input-group { display: flex; gap: 10px; margin-bottom: 12px; }

    #reviewInput {
      flex: 1;
      background: var(--surface3);
      border: 1px solid rgba(255,255,255,0.1);
      color: white;
      padding: 12px 18px;
      border-radius: 12px;
      outline: none;
    }

    #rating {
      background: var(--surface3);
      border: 1px solid rgba(255,255,255,0.1);
      color: gold;
      padding: 0 10px;
      border-radius: 12px;
      cursor: pointer;
    }

    .btn-send-review {
      width: 100%;
      background: var(--gold);
      color: #111;
      border: none;
      padding: 14px;
      border-radius: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s;
    }
    .btn-send-review:hover { background: var(--gold-light); }

    .close-popup {
      background: none; border: none; color: #555; font-size: 24px; cursor: pointer;
    }
    .close-popup:hover { color: white; }

    @media (max-width: 480px) {
      #feedbackBtn { bottom: 20px; left: 20px; width: 50px; height: 50px; font-size: 20px; }
      .feedback-content { max-height: 90vh; }
    }

    /* ══════════════════════════════
       FOOTER
    ══════════════════════════════ */
    footer {
      background: #050505;
      border-top: 1px solid rgba(255,255,255,0.05);
      padding: 60px 40px 36px;
      text-align: center;
    }

    .footer-logo {
      font-size: 30px;
      font-weight: 900;
      letter-spacing: 5px;
      background: linear-gradient(135deg, var(--gold), var(--gold-light));
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 14px;
    }

    .footer-tagline {
      color: #555;
      font-size: 14px;
      letter-spacing: 1px;
    }

    .footer-links {
      display: flex;
      justify-content: center;
      gap: 28px;
      margin: 24px 0;
      flex-wrap: wrap;
    }

    .footer-links a {
      color: #555;
      text-decoration: none;
      font-size: 13px;
      letter-spacing: 1px;
      text-transform: uppercase;
      transition: color 0.2s;
    }

    .footer-links a:hover { color: var(--gold); }

    .footer-copy {
      color: #333;
      font-size: 12px;
      margin-top: 24px;
      padding-top: 24px;
      border-top: 1px solid rgba(255,255,255,0.04);
    }

    /* ══════════════════════════════
       WHATSAPP FLOAT
    ══════════════════════════════ */
    .whatsapp-float {
      position: fixed;
      bottom: 30px; right: 30px;
      background: linear-gradient(135deg, #25D366, #1DA851);
      color: white;
      width: 60px; height: 60px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      text-decoration: none;
      font-size: 28px;
      box-shadow: 0 8px 32px rgba(37,211,102,0.4);
      z-index: 150;
      transition: transform 0.3s, box-shadow 0.3s;
      animation: pulse 2.5s infinite;
    }

    .whatsapp-float:hover {
      transform: scale(1.12);
      box-shadow: 0 14px 44px rgba(37,211,102,0.6);
    }

    /* ══════════════════════════════
       ANIMATIONS
    ══════════════════════════════ */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(32px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes bounce {
      0%, 100% { transform: translateX(-50%) translateY(0); }
      50%       { transform: translateX(-50%) translateY(-10px); }
    }

    .whatsapp-btn {
      background: #25D366;
      color: white;
      padding: 14px 28px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-size: 15px;
      letter-spacing: 0.5px;
      transition: transform 0.2s, background 0.2s, box-shadow 0.2s;
      border: none;
      cursor: pointer;
    }

    .whatsapp-btn:hover {
      background: #1ebe5d;
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(37, 211, 102, 0.4);
    }

    @keyframes pulse {
      0%, 100% { box-shadow: 0 8px 32px rgba(37,211,102,0.4); }
      50%       { box-shadow: 0 8px 44px rgba(37,211,102,0.7); }
    }

    @keyframes shimmer {
      0%   { background-position: 0% center; }
      100% { background-position: 200% center; }
    }

    .fade-in {
      opacity: 0;
      transform: translateY(40px);
      transition: opacity 0.75s ease, transform 0.75s ease;
    }

    .fade-in.visible { opacity: 1; transform: translateY(0); }

    /* ══════════════════════════════
       RESPONSIVE
    ══════════════════════════════ */
    @media (max-width: 768px) {
      nav { padding: 14px 20px; }
      .nav-center { display: none; }
      .hamburger { display: flex; }
      .hero h1 { letter-spacing: -1px; }
      .stats-bar { gap: 0; }
      .stat-item { padding: 20px 24px; min-width: 140px; }
      .products { padding: 16px 14px 60px; gap: 16px; }
      .card { width: calc(50% - 8px); min-width: 160px; }
      .card-img-wrap { height: 220px; }
      .promo-banner { margin: 0 14px 50px; padding: 40px 20px; }
      .cart-drawer { width: 100vw; }
      footer { padding: 40px 20px 28px; }
    }

    @media (max-width: 480px) {
      .card { width: 100%; max-width: 360px; }
    }

    /* ══════════════════════════════
       RTL & ARABIC FIXES + MOBILE OVERFLOW
    ══════════════════════════════ */
    html[lang="ar"] body {
      font-size: 1.05rem;
    }
    
    html[lang="ar"] .hero h1 {
      font-size: clamp(38px, 8vw, 86px);
      line-height: 1.3;
    }
    
    html[lang="ar"] .nav-center a,
    html[lang="ar"] .nav-login-btn,
    html[lang="ar"] .cart-btn {
      font-size: 15px;
      font-weight: 700;
      letter-spacing: 0;
    }

    html[lang="ar"] .search-icon {
      left: auto;
      right: 18px;
    }

    html[lang="ar"] .search-box input {
      padding: 14px 48px 14px 24px;
      font-size: 16px;
    }

    html[lang="ar"] .price .old-price {
      margin-left: 6px;
      margin-right: 0;
    }

    html[lang="ar"] .promo-banner h2 {
      line-height: 1.4;
    }

    html[lang="ar"] .stats-bar {
      direction: rtl;
    }

    /* Mobile header spacing fix */
    @media (max-width: 768px) {
      .nav-login-btn { display: none !important; }
      .nav-right { gap: 8px; }
      #languageSelect { padding: 6px 8px; font-size: 12px; }
      .cart-btn { padding: 8px 12px; font-size: 12px; }
      .nav-logo-text { font-size: 16px; letter-spacing: 1px; }
      .nav-logo img { height: 40px; }
    }
  </style>
</head>

<body>

  <!-- ── NAV ── -->
  <nav id="mainNav">
    <div class="nav-logo" onclick="window.scrollTo({top:0,behavior:'smooth'})">
      <img src="logo_alquds.jpg" alt="Al-Quds Clothing Logo">
      <span class="nav-logo-text">AL-QUDS</span>
    </div>

    <ul class="nav-center">
      <li><a href="#collection">Collection</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="https://wa.me/201002398698" target="_blank">Contact</a></li>
    </ul>

    <div class="nav-right">
      <select id="languageSelect" onchange="changeLanguage()">
        <option value="ar">العربية</option>
        <option value="en" selected>English</option>
      </select>
      <?php if(isset($_SESSION['user_id'])): ?>
        <button class="nav-login-btn" onclick="window.location.href='?logout=1'">Logout (<?php echo $_SESSION['user_name']; ?>)</button>
      <?php else: ?>
        <button class="nav-login-btn auth-trigger" id="signupBtn" onclick="openLogin()">Sign Up</button>
      <?php endif; ?>
      <button class="cart-btn" id="cartOpenBtn" aria-label="Open cart">
        🛒 Cart <span class="cart-count" id="cartCount">0</span>
      </button>
      <button class="hamburger" id="hamburgerBtn" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- ── MOBILE NAV ── -->
  <div class="mobile-nav" id="mobileNav">
    <button class="mobile-nav-close" id="mobileNavClose">✕</button>
    <a href="#collection" onclick="closeMobileNav()">Collection</a>
    <a href="#about" onclick="closeMobileNav()">About</a>
    <a href="https://wa.me/201002398698" target="_blank">Contact</a>
    <?php if(isset($_SESSION['user_id'])): ?>
      <a href="?logout=1">Logout (<?php echo $_SESSION['user_name']; ?>)</a>
    <?php else: ?>
      <a href="#" class="auth-trigger" onclick="event.preventDefault(); openLogin(); closeMobileNav();">Sign Up</a>
    <?php endif; ?>
  </div>

  <!-- ── HERO ── -->
  <section class="hero" id="home">
    <div class="hero-bg"></div>
    <div class="hero-visuals"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <div class="hero-tag">✦ AL-QUDS LUXURY LINE 2026</div>
      <h1>Redefining <span class="gold-text">Elegance.</span><br />Mastering Style.</h1>
      <p class="hero-sub">Sophisticated tailoring and premium accessories for the discerning individual.</p>
      <div class="hero-btns">
        <button class="btn-primary" onclick="document.getElementById('collection').scrollIntoView({behavior:'smooth'})">View Boutique →</button>
        <button class="btn-outline" onclick="window.open('https://wa.me/201002398698')">💬 Bespoke Inquiry</button>
      </div>
    </div>
    <div class="scroll-hint">Scroll</div>
  </section>

  <!-- ── STATS ── -->
  <div class="stats-bar fade-in">
    <div class="stat-item">
      <div class="stat-num">1,200+</div>
      <div class="stat-label">Discerning Clients</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">8</div>
      <div class="stat-label">Boutique Collections</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">100%</div>
      <div class="stat-label">Premium Quality</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">Fast</div>
      <div class="stat-label">Delivery</div>
    </div>
  </div>

  <!-- ── COLLECTION ── -->
  <section id="collection">
    <div class="section-title fade-in">
      <div class="eyebrow">✦ Our Products</div>
      <h2>Latest Collection</h2>
      <p>Handpicked pieces built for style &amp; comfort</p>
    </div>

    <!-- Search Bar -->
    <div class="search-wrap">
      <div class="search-box">
        <span class="search-icon">🔍</span>
        <input type="text" id="searchInput" placeholder="ابحث عن منتج..." oninput="searchProducts()" />
      </div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
      <button class="filter-tab active" data-filter="all" onclick="filterCards('all', this)">All</button>
      <button class="filter-tab" data-filter="suits" onclick="filterCards('suits', this)">Suits</button>
      <button class="filter-tab" data-filter="shoes" onclick="filterCards('shoes', this)">Shoes</button>
      <button class="filter-tab" data-filter="accessories" onclick="filterCards('accessories', this)">Accessories</button>
    </div>

    <div class="products" id="productGrid">

      <div class="card fade-in" data-category="suits" id="card-suit-1">
        <div class="card-img-wrap">
          <span class="card-badge">BESPOKE</span>
          <img src="https://images.unsplash.com/photo-1594932224011-80106759cfa3?w=600&auto=format&fit=crop" alt="Midnight Navy Slim Suit" loading="lazy" />
          <div class="card-overlay">
            <button class="quick-view-btn" onclick="viewProduct(event, this)">View</button>
            <button class="quick-view-btn" onclick="addToCart(event,'Midnight Navy Slim Suit',450,'suits','https://images.unsplash.com/photo-1594932224011-80106759cfa3?w=120&auto=format&fit=crop')">+ Add to Cart</button>
          </div>
        </div>
        <div class="card-body">
          <div class="card-category-tag">Suits</div>
          <h3>Midnight Navy Slim Suit</h3>
          <div class="card-meta">
            <span class="price">$450</span>
            <span class="rating">★★★★★</span>
          </div>
          <button class="btn-buy" onclick="buyNow(this)">Inquire Now</button>
        </div>
      </div>

      <div class="card fade-in" data-category="suits" id="card-suit-2">
        <div class="card-img-wrap">
          <span class="card-badge new-badge">EXTRACT</span>
          <img src="https://images.unsplash.com/photo-1593032465175-481ac7f402a1?w=600&auto=format&fit=crop" alt="Charcoal Italian Wool Suit" loading="lazy" />
          <div class="card-overlay">
            <button class="quick-view-btn" onclick="viewProduct(event, this)">View</button>
            <button class="quick-view-btn" onclick="addToCart(event,'Charcoal Italian Wool Suit',580,'suits','https://images.unsplash.com/photo-1593032465175-481ac7f402a1?w=120&auto=format&fit=crop')">+ Add to Cart</button>
          </div>
        </div>
        <div class="card-body">
          <div class="card-category-tag">Suits</div>
          <h3>Charcoal Italian Wool Suit</h3>
          <div class="card-meta">
            <span class="price">$580</span>
            <span class="rating">★★★★★</span>
          </div>
          <button class="btn-buy" onclick="buyNow(this)">Inquire Now</button>
        </div>
      </div>

      <div class="card fade-in" data-category="shoes" id="card-shoe-1">
        <div class="card-img-wrap">
          <img src="https://images.unsplash.com/photo-1542272454315-4c01d7afdf4a?w=600&auto=format&fit=crop" alt="Oxford Leather Shoes" loading="lazy" />
          <div class="card-overlay">
            <button class="quick-view-btn" onclick="viewProduct(event, this)">View</button>
            <button class="quick-view-btn" onclick="addToCart(event,'Oxford Leather Shoes',220,'shoes','https://images.unsplash.com/photo-1542272454315-4c01d7afdf4a?w=120&auto=format&fit=crop')">+ Add to Cart</button>
          </div>
        </div>
        <div class="card-body">
          <div class="card-category-tag">Shoes</div>
          <h3>Oxford Leather Shoes</h3>
          <div class="card-meta">
            <span class="price">$220</span>
            <span class="rating">★★★★★</span>
          </div>
          <button class="btn-buy" onclick="buyNow(this)">Order Now</button>
        </div>
      </div>

      <div class="card fade-in" data-category="accessories" id="card-acc-1">
        <div class="card-img-wrap">
          <span class="card-badge sale-badge">LIMITED</span>
          <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&auto=format&fit=crop" alt="Premium Leather Handbag" loading="lazy" />
          <div class="card-overlay">
            <button class="quick-view-btn" onclick="viewProduct(event, this)">View</button>
            <button class="quick-view-btn" onclick="addToCart(event,'Premium Leather Handbag',350,'accessories','https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=120&auto=format&fit=crop')">+ Add to Cart</button>
          </div>
        </div>
        <div class="card-body">
          <div class="card-category-tag">Accessories</div>
          <h3>Premium Leather Handbag</h3>
          <div class="card-meta">
            <span class="price"><span class="old-price">$450</span>$350</span>
            <span class="rating">★★★★★</span>
          </div>
          <button class="btn-buy" onclick="buyNow(this)">Order Now</button>
        </div>
      </div>

      <!-- T-SHIRT 5 -->
      <div class="card fade-in" data-category="tshirt" id="card-tshirt-5">
        <div class="card-img-wrap">
          <span class="card-badge new-badge">NEW</span>
          <img src="https://images.unsplash.com/photo-1562157873-818bc0726f68?w=600&auto=format&fit=crop" alt="Striped Premium T-Shirt" loading="lazy" />
          <div class="card-overlay">
            <button class="quick-view-btn" onclick="viewProduct(event, this)">?? View</button>
            <button class="quick-view-btn" onclick="addToCart(event,'Striped Premium T-Shirt',35,'tshirt','https://images.unsplash.com/photo-1562157873-818bc0726f68?w=120&auto=format&fit=crop')">+ Add to Cart</button>
          </div>
        </div>
        <div class="card-body">
          <div class="card-category-tag">T-Shirt</div>
          <h3>Striped Premium T-Shirt</h3>
          <div class="card-meta">
            <span class="price">$35</span>
            <span class="rating">★★★★★</span>
          </div>
          <div class="sizes">
            <span class="size-chip" onclick="selectSize(this)">S</span>
            <span class="size-chip active" onclick="selectSize(this)">M</span>
            <span class="size-chip" onclick="selectSize(this)">L</span>
            <span class="size-chip" onclick="selectSize(this)">XL</span>
          </div>
          <button class="btn-buy" onclick="buyNow(this)">Buy Now</button>
        </div>
      </div>

      <div class="card fade-in" data-category="suits" id="card-suit-3">
        <div class="card-img-wrap">
          <img src="https://images.unsplash.com/photo-1598808503746-f34c53b9323e?w=600&auto=format&fit=crop" alt="Classic Tuxedo" loading="lazy" />
          <div class="card-overlay">
            <button class="quick-view-btn" onclick="viewProduct(event, this)">View</button>
            <button class="quick-view-btn" onclick="addToCart(event,'Classic Tuxedo',750,'suits','https://images.unsplash.com/photo-1598808503746-f34c53b9323e?w=120&auto=format&fit=crop')">+ Add to Cart</button>
          </div>
        </div>
        <div class="card-body">
          <div class="card-category-tag">Suits</div>
          <h3>Classic Tuxedo</h3>
          <div class="card-meta">
            <span class="price">$750</span>
            <span class="rating">★★★★★</span>
          </div>
          <button class="btn-buy" onclick="buyNow(this)">Inquire Now</button>
        </div>
      </div>

      <div class="card fade-in" data-category="accessories" id="card-acc-2">
        <div class="card-img-wrap">
          <img src="https://images.unsplash.com/photo-1627140614032-680f4f95d85c?w=600&auto=format&fit=crop" alt="Executive Briefcase" loading="lazy" />
          <div class="card-overlay">
            <button class="quick-view-btn" onclick="viewProduct(event, this)">View</button>
            <button class="quick-view-btn" onclick="addToCart(event,'Executive Briefcase',280,'accessories','https://images.unsplash.com/photo-1627140614032-680f4f95d85c?w=120&auto=format&fit=crop')">+ Add to Cart</button>
          </div>
        </div>
        <div class="card-body">
          <div class="card-category-tag">Accessories</div>
          <h3>Executive Briefcase</h3>
          <div class="card-meta">
            <span class="price">$280</span>
            <span class="rating">★★★★★</span>
          </div>
          <button class="btn-buy" onclick="buyNow(this)">Order Now</button>
        </div>
      </div>

    </div>
  </section>

  <!-- ── PROMO BANNER ── -->
  <div class="promo-banner fade-in" id="about">
    <h2>Order via <span>WhatsApp</span> — Fast &amp; Easy</h2>
    <p>Get your favorite pieces delivered to your door. Chat with us directly for size, color &amp; custom orders.</p>
    <a href="https://wa.me/201002398698" target="_blank" class="whatsapp-btn">
      💬 Chat on WhatsApp
    </a>
  </div>

  <!-- ── FOOTER ── -->
  <footer>
    <div class="footer-logo">AL-QUDS CLOTHING</div>
    <p class="footer-tagline">Excellence in every stitch. Since 2026. ✦</p>
    <div class="footer-links">
      <a href="#collection">Collection</a>
      <a href="#about">About</a>
      <a href="https://wa.me/201002398698" target="_blank">WhatsApp</a>
    </div>

    <div style="margin: 28px auto 0; max-width: 500px; padding: 24px 28px; background: rgba(212,168,67,0.06); border: 1px solid rgba(212,168,67,0.15); border-radius: 16px;">
      <p style="margin: 0 0 10px; font-size: 15px; color: #ccc; font-weight: 600;">📍 Location: <span style="color: var(--gold);">Fayoum, Ibshaway, Al-Ramlayah St.</span></p>
      <p style="margin: 0; font-size: 15px; color: #ccc; font-weight: 600;">📞 Contact: 
        <a href="tel:01002398698" style="color: var(--gold); text-decoration: none; font-weight: 700; transition: color 0.2s;">01002398698</a> / 
        <a href="tel:01152998910" style="color: var(--gold); text-decoration: none; font-weight: 700; transition: color 0.2s;">01152998910</a>
      </p>
    </div>

    <p class="footer-copy">© 2026 Al-Quds Clothing. All Rights Reserved.</p>
  </footer>

  <!-- ── WHATSAPP FLOAT ── -->
  <a class="whatsapp-float" id="whatsappFloat" href="https://wa.me/201002398698?text=Hello,%20I%20would%20like%20to%20order%20a%20luxury%20piece." target="_blank" aria-label="Chat on WhatsApp">💬</a>

  <!-- ── FEEDBACK ── -->
  <button id="feedbackBtn" title="التعليقات والتقييم">💬</button>

  <div id="feedbackPopup" onclick="closeFeedback()">
    <div class="feedback-content" onclick="event.stopPropagation()">
      <div class="feedback-header">
        <h2>⭐️ تعليقات العملاء</h2>
        <button class="close-popup" onclick="closeFeedback()">✕</button>
      </div>
      <div class="reviews-list" id="reviewsList">
        <div class="review-item">
          <strong>تقييم: ⭐⭐⭐⭐⭐</strong>
          <p>خامة ممتازة جداً وتوصيل سريع للفيوم. شكراً القدس للملابس!</p>
        </div>
        <div class="review-item">
          <strong>تقييم: ⭐⭐⭐⭐⭐</strong>
          <p>أفضل جاكيت جلد اشتريته، فعلاً بريميوم.</p>
        </div>
      </div>
      <div class="feedback-footer">
        <div class="feedback-input-group">
          <input type="text" id="reviewInput" placeholder="اكتب تعليقك هنا...">
          <select id="rating">
            <option value="5">5 ⭐</option>
            <option value="4">4 ⭐</option>
            <option value="3">3 ⭐</option>
            <option value="2">2 ⭐</option>
            <option value="1">1 ⭐</option>
          </select>
        </div>
        <button class="btn-send-review" onclick="addReview()">أرسل تعليقك ✅</button>
      </div>
    </div>
  </div>

  <!-- ── CART DRAWER ── -->
  <div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
  <div class="cart-drawer" id="cartDrawer">
    <div class="cart-header">
      <h3>🛒 Your Cart</h3>
      <button class="cart-close" onclick="closeCart()">✕</button>
    </div>
    <div class="cart-items" id="cartItems">
      <div class="cart-empty" id="cartEmpty">
        <div class="empty-icon">🛍️</div>
        <p>Your cart is empty</p>
      </div>
    </div>
    <div class="cart-footer">
      <div class="cart-total">
        <span>Total</span>
        <strong id="cartTotal">$0</strong>
      </div>
      <button class="btn-whatsapp-order" id="whatsappOrderBtn" onclick="orderViaWhatsApp()">
        💬 Order via WhatsApp
      </button>
      <button class="btn-vodafone-cash" onclick="vodafoneCash()">
        💸 الدفع فودافون كاش
      </button>
    </div>
  </div>

  <!-- ── LIGHTBOX ── -->
  <div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <div class="lightbox-inner" onclick="event.stopPropagation()">
      <button class="lightbox-close" onclick="closeLightbox()">✕</button>
      <img id="lightboxImg" src="" alt="Product View">
      <div id="lightboxName" class="lightbox-name"></div>
    </div>
  </div>

  <!-- ── LOGIN POPUP ── -->
  <div id="loginPopup" <?php if($error_msg != "") echo 'style="display:flex;"'; ?>>
    <div class="login-container">
      <button class="close-login" onclick="closeLogin()">✕</button>
      <h2>Brand Boutique Access</h2>
      
      <p id="loginMessage" class="login-message"><?php echo $error_msg; ?></p>

      <form method="post" action="index.php">
        <input type="text" name="username" placeholder="Username (اسم المستخدم)" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login_submit" class="btn-login">Enter Boutique</button>
      </form>

      <div style="margin: 20px 0; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
        <h3 style="font-size: 16px; margin-bottom: 15px; color: var(--gold);">Create Appointment</h3>
        <form method="post" action="index.php">
          <input type="text" name="name" placeholder="Full Name" required>
          <input type="text" name="username" placeholder="Pick a Username" required>
          <input type="email" name="email" placeholder="Email Address" required>
          <input type="password" name="password" placeholder="Choose Password" required>
          <button type="submit" name="signup_submit" class="btn-signup">Register Account</button>
        </form>
      </div>

      <div style="margin: 20px 0; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; display: flex; flex-direction: column; align-items: center;">
        <div id="g_id_onload"
             data-client_id="452956702998-ivve5qvsvi174l08a3bbfep4cmkqn6o3.apps.googleusercontent.com"
             data-context="signin"
             data-ux_mode="popup"
             data-callback="handleCredentialResponse"
             data-auto_prompt="false">
        </div>

        <div class="g_id_signin"
             data-type="standard"
             data-shape="rectangular"
             data-theme="outline"
             data-text="signin_with"
             data-size="large"
             data-logo_alignment="left">
        </div>
      </div>
    </div>
  </div>

  <script>
    /* ── NAV SCROLL EFFECT ── */
    const mainNav = document.getElementById('mainNav');
    window.addEventListener('scroll', () => {
      mainNav.classList.toggle('scrolled', window.scrollY > 60);
    });

    /* ── MOBILE NAV ── */
    const mobileNav     = document.getElementById('mobileNav');
    const hamburgerBtn  = document.getElementById('hamburgerBtn');
    const mobileNavClose = document.getElementById('mobileNavClose');

    hamburgerBtn.addEventListener('click',  () => mobileNav.classList.add('open'));
    mobileNavClose.addEventListener('click', closeLightbox); // Also close drawer on click? No, closeMobileNav

    function closeMobileNav() { mobileNav.classList.remove('open'); }

    /* ── SCROLL ANIMATIONS ── */
    const observer = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    document.querySelectorAll('.card').forEach((card, i) => {
      card.style.transitionDelay = `${i * 0.1}s`;
    });

    /* ── SIZE CHIPS ── */
    function selectSize(el) {
      const siblings = el.closest('.sizes').querySelectorAll('.size-chip');
      siblings.forEach(s => s.classList.remove('active'));
      el.classList.add('active');
    }

    /* ── BUY NOW (with size details) ── */
    function buyNow(btn) {
      const card = btn.closest('.card');
      const name = card.querySelector('.card-body h3').textContent;
      const category = card.querySelector('.card-category-tag').textContent;
      const activeSize = card.querySelector('.size-chip.active');
      const size = activeSize ? activeSize.textContent : 'غير محدد';
      
      const priceEl = card.querySelector('.price');
      const priceMatch = priceEl.textContent.match(/\$(\d+)/);
      const price = priceMatch ? priceMatch[0] : priceEl.textContent;

      const msg = encodeURIComponent(
        `مرحبا، اريد طلب المنتج التالي:\n` +
        `📦 المنتج: ${name}\n` +
        `🏷️ القسم: ${category}\n` +
        `📐 المقاس: ${size}\n` +
        `💰 السعر: ${price}\n\n` +
        `أرجو تأكيد الطلب ✅`
      );
      window.open(`https://wa.me/201002398698?text=${msg}`, '_blank');
    }

    /* ── LIGHTBOX (Image Zoom) ── */
    function viewProduct(event, btn) {
      event.stopPropagation();
      const card = btn.closest('.card');
      const imgSrc = card.querySelector('img').src;
      const productName = card.querySelector('h3').textContent;
      
      const lightbox = document.getElementById('lightbox');
      document.getElementById('lightboxImg').src = imgSrc;
      document.getElementById('lightboxName').textContent = productName;
      lightbox.classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      document.getElementById('lightbox').classList.remove('open');
      document.body.style.overflow = '';
    }

    /* ── FILTER TABS ── */
    function filterCards(cat, tab) {
      document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      document.querySelectorAll('.card').forEach(card => {
        if (cat === 'all' || card.dataset.category === cat) {
          card.classList.remove('hidden');
        } else {
          card.classList.add('hidden');
        }
      });
    }

    /* ── SEARCH ── */
    function searchProducts() {
      const input = document.getElementById('searchInput').value.toLowerCase();
      const cards = document.querySelectorAll('.card');

      cards.forEach(card => {
        const name = card.querySelector('.card-body h3').textContent.toLowerCase();
        if (name.includes(input)) {
          card.classList.remove('hidden');
        } else {
          card.classList.add('hidden');
        }
      });

      if (input.length > 0) {
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
      } else {
        const allTab = document.querySelector('.filter-tab[data-filter="all"]');
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
        if(allTab) allTab.classList.add('active');
      }
    }

    function vodafoneCash(){
      alert("قم بتحويل المبلغ عبر فودافون كاش على الرقم: 01002398698 ثم أرسل صورة التحويل على واتساب لتأكيد الطلب");
    }

    /* ── FEEDBACK SYSTEM ── */
    const fBtn = document.getElementById("feedbackBtn");
    const fPop = document.getElementById("feedbackPopup");

    fBtn.onclick = () => {
      fPop.style.display = "flex";
      document.body.style.overflow = "hidden";
    };

    function closeFeedback() {
      fPop.style.display = "none";
      document.body.style.overflow = "";
    }

    function addReview() {
      const input = document.getElementById("reviewInput");
      const rating = document.getElementById("rating").value;
      const list = document.getElementById("reviewsList");

      if (input.value.trim() === "") {
        alert("من فضلك اكتب تعليقك أولاً! 😊");
        return;
      }

      const review = document.createElement("div");
      review.className = "review-item";
      review.style.animation = "fadeUp 0.5s ease both";
      review.innerHTML = `<strong>تقييم: ${"⭐".repeat(rating)}</strong><p>${input.value}</p>`;

      list.prepend(review);
      input.value = "";
    }

    /* ── CART ── */
    let cartItems = [];

    function openCart() {
      document.getElementById('cartDrawer').classList.add('open');
      document.getElementById('cartOverlay').classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeCart() {
      document.getElementById('cartDrawer').classList.remove('open');
      document.getElementById('cartOverlay').classList.remove('open');
      document.body.style.overflow = '';
    }

    document.getElementById('cartOpenBtn').addEventListener('click', openCart);

    function addToCart(event, name, price, category, imgSrc) {
      event.stopPropagation();
      const existing = cartItems.find(i => i.name === name);
      if (existing) {
        existing.qty++;
      } else {
        cartItems.push({ name, price, category, imgSrc, qty: 1, id: Date.now() });
      }
      renderCart();
      openCart();

      // animate count
      const countEl = document.getElementById('cartCount');
      countEl.style.transform = 'scale(1.6)';
      setTimeout(() => countEl.style.transform = '', 300);
    }

    function removeCartItem(id) {
      cartItems = cartItems.filter(i => i.id !== id);
      renderCart();
    }

    function renderCart() {
      const container = document.getElementById('cartItems');
      const empty     = document.getElementById('cartEmpty');
      const countEl   = document.getElementById('cartCount');
      const totalEl   = document.getElementById('cartTotal');

      const total = cartItems.reduce((sum, i) => sum + i.price * i.qty, 0);
      const count = cartItems.reduce((sum, i) => sum + i.qty, 0);

      countEl.textContent = count;
      totalEl.textContent = `$${total}`;

      // clear previous items (keep empty msg)
      const prevItems = container.querySelectorAll('.cart-item');
      prevItems.forEach(el => el.remove());

      if (cartItems.length === 0) {
        empty.style.display = 'flex';
        return;
      }

      empty.style.display = 'none';

      const currentLang = document.documentElement.lang || 'en';
      const qtyText = currentLang === 'ar' ? 'الكمية:' : 'Qty:';

      cartItems.forEach(item => {
        const div = document.createElement('div');
        div.className = 'cart-item';
        div.innerHTML = `
          <img src="${item.imgSrc}" alt="${item.name}" />
          <div class="cart-item-info">
            <h4>${item.name}</h4>
            <div class="cart-item-size">${qtyText} ${item.qty}</div>
            <div class="cart-item-bottom">
              <span class="cart-item-price">$${item.price * item.qty}</span>
              <button class="cart-item-remove" onclick="removeCartItem(${item.id})">🗑</button>
            </div>
          </div>`;
        container.appendChild(div);
      });
      
      if (typeof translateNode === 'function') {
        translateNode(container, currentLang);
      }
    }

    function orderViaWhatsApp() {
      if (cartItems.length === 0) return;
      const lines = cartItems.map(i => `• ${i.name} x${i.qty} — $${i.price * i.qty}`).join('\n');
      const total = cartItems.reduce((sum, i) => sum + i.price * i.qty, 0);
      const msg   = encodeURIComponent(`مرحبا اريد طلب:\n${lines}\n\nالإجمالي: $${total}`);
      window.open(`https://wa.me/201002398698?text=${msg}`, '_blank');
    }

    /* ── AUTH SYSTEM ── */
    const signupBtn = document.getElementById("signupBtn");
    const loginPopup = document.getElementById("loginPopup");
    const loginMsg = document.getElementById("loginMessage");

    function openLogin() {
      const loginPopup = document.getElementById("loginPopup");
      if(loginPopup) {
        loginPopup.style.display = "flex";
        document.body.style.overflow = "hidden";
      }
    }

    function closeLogin() {
      loginPopup.style.display = "none";
      document.body.style.overflow = "";
      // Error message is now handled by PHP
    }

    // Google Sign-In Callback
    function handleCredentialResponse(response) {
      const responsePayload = parseJwt(response.credential);
      localStorage.setItem('user', JSON.stringify(responsePayload));
      const signupBtn = document.getElementById("signupBtn");
      if (signupBtn) {
        signupBtn.innerHTML = `<img src="${responsePayload.picture}" style="width:20px; height:20px; border-radius:50%; margin-right:8px; vertical-align:middle;"> ${responsePayload.name}`;
      }
      alert("أهلاً بك يا " + responsePayload.name + "\nتم تسجيل الدخول بنجاح!");
      location.reload();
    }

    function logoutUser() {
      if (confirm("هل تريد تسجيل الخروج؟")) {
        localStorage.removeItem('user');
        location.reload();
      }
    }

    function parseJwt(token) {
      var base64Url = token.split('.')[1];
      var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
      var jsonPayload = decodeURIComponent(window.atob(base64).split('').map(function(c) {
          return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
      }).join(''));
      return JSON.parse(jsonPayload);
    }

    /* ── LANGUAGE SWITCHER ── */
    const translations = {
      "AL-QUDS": "القدس",
      "Collection": "المجموعة",
      "About": "من نحن",
      "Contact": "تواصل معنا",
      "Sign Up": "تسجيل الدخول",
      "🛒 Cart": "🛒 العربة",
      "✦ AL-QUDS LUXURY LINE 2026": "✦ مجموعة القدس الفاخرة ٢٠٢٦",
      "Redefining": "إعادة تعريف",
      "Elegance.": "الأناقة.",
      "Mastering Style.": "إتقان النمط.",
      "Sophisticated tailoring and premium accessories for the discerning individual.": "خياطة راقية وإكسسوارات ممتازة للأفراد المتميزين.",
      "View Boutique →": "تصفح المتجر ←",
      "💬 Bespoke Inquiry": "💬 استفسار خاص",
      "Scroll": "مرر للأسفل",
      "1,200+": "١٢٠٠+",
      "Discerning Clients": "عملاء مميزون",
      "8": "٨",
      "Boutique Collections": "تشكيلات المتجر",
      "100%": "٪١٠٠",
      "Premium Quality": "جودة عالية",
      "Fast": "سريع",
      "Delivery": "التوصيل",
      "✦ Our Products": "✦ منتجاتنا",
      "Latest Collection": "أحدث التشكيلات",
      "Handpicked pieces built for style & comfort": "قطع مختارة بعناية صممت للأناقة والراحة",
      "All": "الكل",
      "Suits": "بدل",
      "Shoes": "أحذية",
      "Accessories": "إكسسوارات",
      "BESPOKE": "تفصيل",
      "Midnight Navy Slim Suit": "بدلة كحلي منتصف الليل",
      "View": "عرض",
      "+ Add to Cart": "+ أضف للعربة",
      "Inquire Now": "استفسر الآن",
      "EXTRACT": "مستخلص",
      "Charcoal Italian Wool Suit": "بدلة صوف إيطالي فحمي",
      "Oxford Leather Shoes": "حذاء أكسفورد جلدي",
      "Order Now": "اطلب الآن",
      "LIMITED": "محدود",
      "Premium Leather Handbag": "حقيبة جلدية فاخرة",
      "NEW": "جديد",
      "Striped Premium T-Shirt": "تيشيرت مقلم",
      "T-Shirt": "تيشيرت",
      "Buy Now": "شراء الآن",
      "Classic Tuxedo": "توكسيدو كلاسيكي",
      "Executive Briefcase": "حقيبة أعمال تنفيذية",
      "Order via WhatsApp — Fast & Easy": "الطلب عبر واتساب — سريع وسهل",
      "Order via": "الطلب عبر",
      "WhatsApp": "واتساب",
      "— Fast & Easy": "— سريع وسهل",
      "Get your favorite pieces delivered to your door. Chat with us directly for size, color & custom orders.": "احصل على قطعك المفضلة حتى باب منزلك. تواصل معنا مباشرة لتحديد المقاس واللون أو لطلبات خاصة.",
      "💬 Chat on WhatsApp": "💬 تواصل عبر واتساب",
      "AL-QUDS CLOTHING": "أزياء القدس",
      "Excellence in every stitch. Since 2026. ✦": "التميز في كل غرزة. منذ ٢٠٢٦ ✦",
      "© 2026 Al-Quds Clothing. All Rights Reserved.": "© 2026 أزياء القدس. جميع الحقوق محفوظة.",
      "🛒 Your Cart": "🛒 عربة التسوق",
      "Your cart is empty": "عربة التسوق فارغة",
      "Total": "الإجمالي",
      "💬 Order via WhatsApp": "💬 الطلب عبر واتساب",
      "Qty:": "الكمية:",
      "Login / دخول": "دخول",
      "Create Account / إنشاء حساب": "إنشاء حساب",
      "Username / اسم المستخدم": "اسم المستخدم",
      "Password / كلمة السر": "كلمة المرور",
      "Account (Admin)": "الحساب (أدمن)",
      "🛒 Cart ": "🛒 العربة ",
      "?? View": "عرض",
      "💸 الدفع فودافون كاش": "💸 الدفع فودافون كاش",
      "ابحث عن منتج...": "Search for a product..."
    };

    function translateNode(node, lang) {
      if (node.nodeType === 3) {
        let text = node.nodeValue.trim();
        if (text) {
          if (!node.originalText) {
            node.originalText = node.nodeValue;
          }
          let key = node.originalText.trim();
          if (lang === 'ar' && translations[key]) {
            node.nodeValue = node.originalText.replace(key, translations[key]);
          } else if (lang === 'en') {
            node.nodeValue = node.originalText;
          }
        }
      } else if (node.nodeType === 1) {
        if (node.id === 'languageSelect' || node.tagName === 'SCRIPT' || node.tagName === 'STYLE') return;
        if (node.placeholder) {
          if (!node.originalPlaceholder) node.originalPlaceholder = node.placeholder;
          let key = node.originalPlaceholder;
          if (lang === 'ar' && translations[key]) {
            node.placeholder = translations[key];
          } else if (lang === 'en') {
            node.placeholder = key;
          }
        }
        for (let child of node.childNodes) {
          translateNode(child, lang);
        }
      }
    }

    // Check for existing session and translate on initial load
    document.addEventListener("DOMContentLoaded", () => {
      const savedUser = localStorage.getItem('user');
      if (savedUser) {
        const user = JSON.parse(savedUser);
        const signupBtn = document.getElementById("signupBtn");
        if (signupBtn) {
          signupBtn.innerHTML = `<img src="${user.picture}" style="width:20px; height:20px; border-radius:50%; margin-right:8px; vertical-align:middle;"> ${user.name}`;
        }
      }
      const select = document.getElementById("languageSelect");
      if (select && select.value === "ar") changeLanguage();
    });

    function changeLanguage() {
      const lang = document.getElementById("languageSelect").value;
      if (lang === "ar") {
        document.documentElement.lang = "ar";
        document.documentElement.dir = "rtl";
        translateNode(document.body, "ar");
      } else {
        document.documentElement.lang = "en";
        document.documentElement.dir = "ltr";
        translateNode(document.body, "en");
      }
    }
  </script>

</body>
</html>
