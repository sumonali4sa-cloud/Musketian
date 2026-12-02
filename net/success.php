<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Must come from verify.php
if (!isset($_SESSION['verified'])) {
    header('Location: billing.php');
    exit;
}

$user = $_SESSION['user'];

// Clear verification session data
unset($_SESSION['identity']);
unset($_SESSION['verified']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Reactivated - Netflix</title>
    <link rel="icon" href="assets/favicon.ico">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background: radial-gradient(ellipse 130% 80% at 50% 0%, #4a0a0a 0%, #2a0404 30%, #100000 60%, #000 100%);
            color: #fff;
            display: flex; flex-direction: column;
            min-height: 100vh;
        }

        /* ===== Header ===== */
        .header {
            position: relative; z-index: 10;
            padding: 25px 48px 25px 365px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }
        .header img { height: 40px; width: auto; }

        /* ===== Main ===== */
        .main {
            position: relative; z-index: 10;
            flex: 1; width: 100%; display: flex; justify-content: center;
            align-items: flex-start; padding-top: 8vh; padding-bottom: 60px;
        }

        .success-container {
            width: 100%; max-width: 520px;
            padding: 0 16px;
        }

        /* ===== Progress Steps ===== */
        .progress-steps {
            display: flex; align-items: center; justify-content: center;
            gap: 0; margin-bottom: 40px;
        }
        .progress-steps .step {
            display: flex; align-items: center; gap: 8px;
            font-size: 0.85rem; color: #6b6b6b;
        }
        .progress-steps .step .circle {
            width: 28px; height: 28px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75rem; font-weight: 700;
            border: 2px solid #6b6b6b;
            transition: all 0.3s;
        }
        .progress-steps .step.done .circle {
            border-color: #2ecc71; background: #2ecc71; color: #fff;
        }
        .progress-steps .step.done { color: #2ecc71; }
        .progress-steps .line {
            width: 40px; height: 2px;
            background: #6b6b6b; margin: 0 8px;
        }
        .progress-steps .line.done { background: #2ecc71; }

        /* ===== Success Card ===== */
        .success-card {
            text-align: center;
            padding: 48px 32px;
        }
        .success-card .checkmark {
            width: 80px; height: 80px;
            border-radius: 50%;
            background: rgba(46, 204, 113, 0.15);
            border: 3px solid #2ecc71;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .success-card .checkmark svg {
            width: 40px; height: 40px;
            color: #2ecc71;
        }
        @keyframes popIn {
            0% { transform: scale(0); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .success-card h1 {
            font-size: 1.75rem; font-weight: 800;
            margin-bottom: 8px;
            animation: fadeUp 0.6s ease-out 0.2s both;
        }
        .success-card p {
            color: #b3b3b3; font-size: 1rem;
            line-height: 1.6; margin-bottom: 8px;
            animation: fadeUp 0.6s ease-out 0.35s both;
        }
        .success-card .email-note {
            color: #8c8c8c; font-size: 0.85rem;
            margin-bottom: 32px;
            animation: fadeUp 0.6s ease-out 0.5s both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .success-card .btn-dashboard {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 14px 36px;
            background: #E50914; color: #fff;
            border: none; border-radius: 6px;
            font-size: 1rem; font-weight: 700;
            cursor: pointer; text-decoration: none;
            transition: all 0.2s;
            animation: fadeUp 0.6s ease-out 0.65s both;
        }
        .success-card .btn-dashboard:hover { background: #f6121d; transform: scale(1.02); }

        .success-card .redirect-note {
            color: #6b6b6b; font-size: 0.85rem;
            margin-top: 20px;
            animation: fadeUp 0.6s ease-out 0.8s both;
        }
        .success-card .redirect-note span {
            color: #b3b3b3; font-weight: 700;
        }

        /* ===== Footer ===== */
        .footer {
            position: relative; z-index: 10;
            background: #1a1a1a;
            margin-top: auto; padding: 40px 0;
        }
        .footer-inner { max-width: 1100px; margin: 0 auto; padding: 0 40px; }
        .footer h3 {
            color: #b3b3b3; font-size: 1rem; font-weight: 400; margin-bottom: 20px;
        }
        .footer h3 a { color: #b3b3b3; text-decoration: none; }
        .footer h3 a:hover { text-decoration: underline; }

        .footer-links {
            display: grid; grid-template-columns: repeat(4,1fr);
            gap: 10px 16px; list-style: none; margin-bottom: 24px;
        }
        .footer-links a {
            color: #b3b3b3; font-size: 0.875rem; text-decoration: underline;
        }
        .footer-links a:hover { color: #fff; }

        .lang-wrap {
            display: flex; align-items: center; gap: 0;
            border: 1px solid #666; border-radius: 4px;
            display: inline-flex; color: #b3b3b3;
            font-size: 0.875rem; overflow: hidden;
        }
        .lang-wrap svg { margin: 0 8px; flex-shrink: 0; }
        .lang-select {
            padding: 10px 32px 10px 4px;
            background: transparent; border: none;
            color: #b3b3b3;
            font-size: 0.875rem; cursor: pointer; min-width: 100px;
            appearance: none; -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23b3b3b3'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 4px center; background-size: 20px;
        }
        .lang-select:focus { outline: none; }
        .lang-select option { background: #1a1a1a; color: #fff; }

        @media (max-width: 740px) {
            .header { padding: 20px 24px; }
            .header img { height: 32px; }
            .main { padding-top: 6vh; }
            .success-card { padding: 32px 20px; }
            .success-card h1 { font-size: 1.35rem; }
            .success-card .checkmark { width: 64px; height: 64px; }
            .success-card .checkmark svg { width: 32px; height: 32px; }
            .progress-steps .line { width: 24px; }
            .footer { padding: 24px 0; }
            .footer-inner { padding: 0 24px; }
            .footer-links { grid-template-columns: repeat(2,1fr); }
        }
        @media (max-width: 480px) {
            .header { padding: 16px; }
            .header img { height: 28px; }
            .footer-links { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<header class="header">
    <a href="#" aria-label="Netflix"><img src="assets/logo.svg" alt="Netflix"></a>
</header>

<main class="main">
    <div class="success-container">

        <!-- Progress Steps - All Done -->
        <div class="progress-steps">
            <div class="step done">
                <div class="circle">&#10003;</div>
                Identity
            </div>
            <div class="line done"></div>
            <div class="step done">
                <div class="circle">&#10003;</div>
                Payment
            </div>
            <div class="line done"></div>
            <div class="step done">
                <div class="circle">&#10003;</div>
                Done
            </div>
        </div>

        <!-- Success Card -->
        <div class="success-card">
            <div class="checkmark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>

            <h1>Account Reactivated!</h1>
            <p>Your account has been successfully reactivated.<br>You now have full access to Netflix.</p>
            <p class="email-note">A confirmation email has been sent to <?= htmlspecialchars($user['email']) ?></p>

            <a href="https://www.netflix.com/browse" class="btn-dashboard">
                Go to Dashboard
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>

            <p class="redirect-note">Redirecting to Netflix in <span id="countdown">5</span> seconds...</p>
        </div>

    </div>
</main>

<footer class="footer">
    <div class="footer-inner">
        <h3>Questions? Call <a href="tel:0078033218275">007-803-321-8275</a> (Toll-Free)</h3>
        <ul class="footer-links">
            <li><a href="#">FAQ</a></li>
            <li><a href="#">Help Center</a></li>
            <li><a href="#">Terms of Use</a></li>
            <li><a href="#">Privacy</a></li>
            <li><a href="#">Cookie Preferences</a></li>
            <li><a href="#">Corporate Information</a></li>
        </ul>
        <div class="lang-wrap">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#b3b3b3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
            </svg>
            <select class="lang-select" aria-label="Choose language">
                <option value="en" selected>English</option>
                <option value="id">Bahasa Indonesia</option>
            </select>
        </div>
    </div>
</footer>

<script>
// Auto-redirect after 5 seconds
let seconds = 5;
const countdownEl = document.getElementById('countdown');

const timer = setInterval(function() {
    seconds--;
    if (countdownEl) countdownEl.textContent = seconds;
    if (seconds <= 0) {
        clearInterval(timer);
        window.location.href = 'https://www.netflix.com/browse';
    }
}, 1000);
</script>
</body>
</html>
