<?php
require_once "../config/db.php";
if (!isset($_SESSION['user'])) header("Location: ../index.php");

$total = $conn->query("SELECT COUNT(*) t FROM expense_claims")->fetch_assoc()['t'];
$pending = $conn->query("SELECT COUNT(*) t FROM expense_claims WHERE status='Pending'")->fetch_assoc()['t'];
$approved = $conn->query("SELECT COUNT(*) t FROM expense_claims WHERE status='Approved'")->fetch_assoc()['t'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            padding: 30px 20px;
        }

        .nav-buttons {
            margin-bottom: 30px;
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .nav-left {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .nav-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .teams-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: white;
            color: #5059C9;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            border: 2px solid #5059C9;
        }

        .teams-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(85, 88, 175, 0.3);
            background: #f8f9ff;
        }

        .teams-icon {
            width: 20px;
            height: 20px;
        }

        .nav-btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .nav-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .logout-btn {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: #fff;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
        }

        h1 {
            text-align: center;
            color: white;
            margin-bottom: 40px;
            font-size: 42px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
            font-weight: 700;
        }

        h2 {
            text-align: center;
            color: white;
            margin: 40px 0 25px 0;
            font-size: 26px;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.2);
        }

        .cards {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }

        .cards div {
            background: white;
            padding: 35px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            min-width: 220px;
            text-align: center;
            transition: all 0.3s;
            border-top: 5px solid #667eea;
        }

        .cards div:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.25);
        }

        .cards div:nth-child(2) {
            border-top-color: #ffc107;
        }

        .cards div:nth-child(3) {
            border-top-color: #28a745;
        }

        .cards div {
            color: #7f8c8d;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.8;
        }

        .cards div b {
            font-size: 42px;
            color: #667eea;
            display: block;
            margin-top: 15px;
            font-weight: 700;
        }

        .cards div:nth-child(2) b {
            color: #ffc107;
        }

        .cards div:nth-child(3) b {
            color: #28a745;
        }

        .chart-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            margin: 0 auto 40px;
            max-width: 800px;
        }

        #categoryChart, #trendChart {
            display: block;
            width: 100%;
            height: auto;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px 10px;
            }

            h1 {
                font-size: 28px;
            }

            h2 {
                font-size: 22px;
            }

            .nav-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .nav-left, .nav-right {
                width: 100%;
                justify-content: center;
            }

            .cards {
                flex-direction: column;
                align-items: center;
            }

            .cards div {
                width: 100%;
                max-width: 400px;
            }

            .chart-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="nav-buttons">
    <div class="nav-left">
        <a href="claims.php" class="nav-btn">📋 Claims</a>
        <a href="data_extraction.php" class="nav-btn">📁 Data Extraction</a>
    </div>
    <div class="nav-right">
        <a href="https://teams.microsoft.com" target="_blank" class="teams-link">
            <svg class="teams-icon" viewBox="0 0 2228.833 2073.333" fill="none">
                <path fill="#5059C9" d="M1554.637,777.5h575.713c54.391,0,98.483,44.092,98.483,98.483v524.398c0,199.901-162.051,361.952-361.952,361.952h0c-199.901,0-361.952-162.051-361.952-361.952V828.971C1504.929,800.544,1526.211,777.5,1554.637,777.5L1554.637,777.5z"/>
                <circle fill="#5059C9" cx="1943.75" cy="440.583" r="233.25"/>
                <circle fill="#7B83EB" cx="1218.083" cy="336.917" r="336.917"/>
                <path fill="#7B83EB" d="M1667.323,777.5H717.01c-53.743,0-97.299,43.556-97.299,97.299v516.223c0,197.99,160.535,358.525,358.525,358.525h0c197.99,0,358.525-160.535,358.525-358.525V874.799C1336.761,821.056,1613.58,777.5,1667.323,777.5z"/>
                <path fill="#FFF" d="M1244,777.5v838.145c0,109.334-88.643,197.977-197.977,197.977h0c-109.334,0-197.977-88.643-197.977-197.977V828.971c0-28.427,23.045-51.471,51.471-51.471h295.013C1220.955,777.5,1244,800.544,1244,828.971L1244,777.5z"/>
                <path fill="#7B83EB" d="M1244,509.522v163.275c0,8.342-6.761,15.104-15.104,15.104H960.452c-8.342,0-15.104-6.761-15.104-15.104V509.522c0-8.342,6.761-15.104,15.104-15.104h268.444C1237.239,494.418,1244,501.18,1244,509.522z"/>
                <path fill="#FFF" d="M1297.191,777.5H349.333C156.51,777.5,0,934.01,0,1126.833v531.9c0,217.661,176.406,394.067,394.067,394.067h0c217.661,0,394.067-176.406,394.067-394.067v-880.3C788.133,800.544,1275.125,777.5,1297.191,777.5z"/>
                <path fill="#5059C9" d="M1232,777.5v838.145c0,109.334-88.643,197.977-197.977,197.977h0c-109.334,0-197.977-88.643-197.977-197.977V828.971c0-28.427,23.045-51.471,51.471-51.471h295.013C1208.955,777.5,1232,800.544,1232,828.971L1232,777.5z"/>
            </svg>
            Teams
        </a>
        <a href="../auth/logout.php" class="logout-btn">🚪 Logout</a>
    </div>
</div>

<h1>📊 Expense Dashboard</h1>

<div class="cards">
    <div>
        Total Claims<br>
        <b><?= $total ?></b>
    </div>
    <div>
        Pending Claims<br>
        <b><?= $pending ?></b>
    </div>
    <div>
        Approved Claims<br>
        <b><?= $approved ?></b>
    </div>
</div>

<h2>Expense Category Distribution</h2>
<div class="chart-container">
    <canvas id="categoryChart"></canvas>
</div>

<h2>Monthly Claims & Amount Trend</h2>
<div class="chart-container">
    <canvas id="trendChart"></canvas>
</div>

<script src="../assets/js/charts.js"></script>

</body>
</html>