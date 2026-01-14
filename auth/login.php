<?php
require_once "../config/db.php";

if ($_POST) {
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $q = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass'");
    if ($q->num_rows > 0) {
        $_SESSION['user'] = $q->fetch_assoc();
        header("Location: ../dashboard/claims.php");
    } else {
        $error = "Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            animation: fadeInUp 0.6s ease;
        }

        .login-form {
            background: white;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
        }

        .login-logo {
            margin-bottom: 25px;
        }

        .login-logo svg {
            filter: drop-shadow(0 4px 8px rgba(102, 126, 234, 0.3));
        }

        .login-form h2 {
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 32px;
            font-weight: 700;
        }

        .login-error {
            background: #f8d7da;
            border: 2px solid #dc3545;
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
            min-height: auto;
        }

        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 15px;
        }

        .login-input {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            background: #f8f9fa;
        }

        .login-input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 16px 24px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .back-home {
            display: inline-block;
            margin-top: 25px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .back-home:hover {
            color: #764ba2;
            transform: translateX(-5px);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .login-form {
                padding: 40px 25px;
            }

            .login-form h2 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <form method="post" class="login-form">
        <div class="login-logo">
            <svg width="80" height="80" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="48" height="48" rx="12" fill="url(#gradient)"/>
                <path d="M14 34V20C14 17.7909 15.7909 16 18 16H30C32.2091 16 34 17.7909 34 20V34" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M24 24V28" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
                <defs>
                    <linearGradient id="gradient" x1="0" y1="0" x2="48" y2="48">
                        <stop offset="0%" stop-color="#667eea"/>
                        <stop offset="100%" stop-color="#764ba2"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
        
        <h2>Admin Login</h2>
        
        <?php if (isset($error)): ?>
            <div class="login-error"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="form-group">
            <label>Username</label>
            <input name="username" type="text" placeholder="Enter username" class="login-input" required>
        </div>
        
        <div class="form-group">
            <label>Password</label>
            <input name="password" type="password" placeholder="Enter password" class="login-input" required>
        </div>
        
        <button type="submit" class="login-btn">Login</button>
        
        <a href="../index.php" class="back-home">← Back to Home</a>
    </form>
</div>

</body>
</html>
