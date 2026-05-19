<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .btn-clear {
            background: linear-gradient(45deg, #6b7280, #9ca3af);
            box-shadow: 0 4px 15px rgba(107, 114, 128, 0.4);
        }
        .btn-clear:hover {
            box-shadow: 0 6px 20px rgba(107, 114, 128, 0.6);
        }
        .login-timer-box {
            background: rgba(255, 165, 0, 0.1);
            border: 1px solid orange;
            padding: 8px 18px;
            border-radius: 10px;
            display: inline-block;
            font-size: 1rem;
            font-weight: bold;
            color: #ffa500;
            margin-bottom: 18px;
            letter-spacing: 1px;
            animation: pulse-border 1s infinite;
        }
        @keyframes pulse-border {
            0%, 100% { border-color: orange; box-shadow: 0 0 6px rgba(255,165,0,0.4); }
            50% { border-color: #ff6600; box-shadow: 0 0 14px rgba(255,102,0,0.7); }
        }
        .btn-row {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="shapes"><div class="shape"></div><div class="shape"></div></div>

    <div class="glass-container">
        <h2>Student Login</h2>
        <div class="login-timer-box" id="loginTimer">⏱ Session Expires In: 02:00</div>
        <form id="studentLoginForm">
            <input type="text" id="name" placeholder="Enter Full Name" required>
            <input type="text" id="usn" placeholder="Enter USN (e.g. 2SD24CS001)" required>
            <div class="btn-row">
                <button type="submit" class="btn btn-blue">Login</button>
                <button type="button" class="btn btn-clear" onclick="clearStudentForm()">Clear</button>
            </div>
        </form>
        <a href="index.php" style="color: #ccc; display: block; margin-top: 15px; text-decoration: none;">⬅ Back to Home</a>
    </div>

    <div id="toast"></div>

    <script>
        // 2-Minute Login Page Timer
        let loginSeconds = 120;
        const loginTimerEl = document.getElementById('loginTimer');

        const loginCountdown = setInterval(() => {
            loginSeconds--;
            if (loginSeconds <= 0) {
                clearInterval(loginCountdown);
                loginTimerEl.style.color = '#ff4d4d';
                loginTimerEl.style.borderColor = '#ff4d4d';
                loginTimerEl.innerText = '⏱ Session Expired! Redirecting...';
                setTimeout(() => { window.location.href = 'index.php'; }, 2000);
            } else {
                const m = Math.floor(loginSeconds / 60).toString().padStart(2, '0');
                const s = (loginSeconds % 60).toString().padStart(2, '0');
                loginTimerEl.innerText = `⏱ Session Expires In: ${m}:${s}`;
                if (loginSeconds <= 30) {
                    loginTimerEl.style.color = '#ff4d4d';
                    loginTimerEl.style.borderColor = '#ff4d4d';
                }
            }
        }, 1000);

        function clearStudentForm() {
            document.getElementById('name').value = '';
            document.getElementById('usn').value = '';
            document.getElementById('name').focus();
        }
    </script>

    <script src="js/main.js"></script>
</body>
</html>
