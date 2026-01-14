<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Management System</title>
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

        .landing-container {
            width: 100%;
            max-width: 1200px;
            text-align: center;
        }

        .landing-header {
            color: white;
            margin-bottom: 60px;
            animation: fadeInDown 0.8s ease;
        }

        .landing-header h1 {
            font-size: 48px;
            margin-bottom: 15px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
            font-weight: 700;
        }

        .landing-header p {
            font-size: 20px;
            opacity: 0.95;
            font-weight: 300;
        }

        .landing-boxes {
            display: flex;
            gap: 40px;
            justify-content: center;
            align-items: stretch;
            flex-wrap: wrap;
            margin-bottom: 50px;
        }

        .landing-box {
            background: white;
            width: 380px;
            padding: 60px 40px;
            border-radius: 20px;
            text-decoration: none;
            color: #333;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease;
        }

        .landing-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .landing-box:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 30px 80px rgba(0,0,0,0.4);
        }

        .staff-box:hover {
            border: 3px solid #667eea;
        }

        .admin-box:hover {
            border: 3px solid #764ba2;
        }

        .box-icon {
            margin-bottom: 25px;
            transition: transform 0.3s ease;
        }

        .landing-box:hover .box-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .staff-box .box-icon {
            color: #667eea;
        }

        .admin-box .box-icon {
            color: #764ba2;
        }

        .landing-box h2 {
            font-size: 32px;
            margin-bottom: 15px;
            color: #2c3e50;
            font-weight: 700;
        }

        .landing-box p {
            font-size: 18px;
            color: #7f8c8d;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .box-arrow {
            font-size: 40px;
            font-weight: bold;
            margin-top: 20px;
            transition: transform 0.3s ease;
        }

        .staff-box .box-arrow {
            color: #667eea;
        }

        .admin-box .box-arrow {
            color: #764ba2;
        }

        .landing-box:hover .box-arrow {
            transform: translateX(10px);
        }

        .landing-footer {
            color: white;
            opacity: 0.9;
            font-size: 16px;
            animation: fadeIn 1s ease 0.5s both;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 0.9;
            }
        }

        @media (max-width: 768px) {
            .landing-header h1 {
                font-size: 32px;
            }

            .landing-header p {
                font-size: 16px;
            }

            .landing-boxes {
                flex-direction: column;
                gap: 25px;
                align-items: center;
            }

            .landing-box {
                width: 100%;
                max-width: 400px;
                padding: 40px 30px;
            }

            .landing-box h2 {
                font-size: 26px;
            }

            .landing-box p {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

<div class="landing-container">
    <div class="landing-header">
        <h1>Staff Expense Management System</h1>
        <p>Digitising and Analysing the Staff Expense Approval Workflow</p>
    </div>

    <div class="landing-boxes">
        <!-- Staff Box -->
        <a href="staff/submit_claim.php" class="landing-box staff-box">
            <div class="box-icon">
                <svg width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <h2>Staff Portal</h2>
            <p>Submit your expense claims</p>
            <div class="box-arrow">→</div>
        </a>

        <!-- Admin Box -->
        <a href="auth/login.php" class="landing-box admin-box">
            <div class="box-icon">
                <svg width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
            </div>
            <h2>Admin Portal</h2>
            <p>Manage claims and view analytics</p>
            <div class="box-arrow">→</div>
        </a>
    </div>

    <div class="landing-footer">
        <p>Northumbria University London | MSc Computing Consultancy Project</p>
    </div>
</div>

</body>
</html>
