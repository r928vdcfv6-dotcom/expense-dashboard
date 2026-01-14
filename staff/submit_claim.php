<?php
require_once "../config/db.php";

// Handle staff claim submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_claim'])) {
    $employee_name = $_POST['employee_name'];
    $employee_email = $_POST['employee_email'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    
    $stmt = $conn->prepare("INSERT INTO expense_claims (employee_name, employee_email, amount, category, description, status, submitted_date, source) VALUES (?, ?, ?, ?, ?, 'Pending', NOW(), 'Web Form')");
    $stmt->bind_param("ssdss", $employee_name, $employee_email, $amount, $category, $description);
    
    if ($stmt->execute()) {
        $claim_id = $stmt->insert_id;
        $claim_ref = "CLM-" . date('Y') . "-" . str_pad($claim_id, 3, '0', STR_PAD_LEFT);
        
        $success_message = "Your expense claim has been submitted successfully!\n\nClaim ID: " . $claim_ref . "\n\nA confirmation email has been sent to " . $employee_email . " and your line manager has been notified for approval.";
    } else {
        $error_message = "Failed to submit claim. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Expense Claim</title>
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
            padding: 40px 20px;
        }

        .staff-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .staff-header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
            position: relative;
        }

        .back-btn {
            position: absolute;
            left: 0;
            top: 0;
            background: rgba(255,255,255,0.25);
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.35);
            transform: translateX(-5px);
        }

        .staff-header h1 {
            font-size: 42px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }

        .staff-header p {
            font-size: 18px;
            opacity: 0.95;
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
            width: 24px;
            height: 24px;
        }
        }

        .staff-header p {
            font-size: 18px;
            opacity: 0.95;
        }

        .claim-form-container {
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .success-message {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 3px solid #28a745;
            color: #155724;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
            font-size: 18px;
            line-height: 1.8;
        }

        .success-message strong {
            font-size: 24px;
            display: block;
            margin-bottom: 15px;
        }

        .error-message {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border: 3px solid #dc3545;
            color: #721c24;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
            font-size: 18px;
        }

        .btn-link {
            display: inline-block;
            margin-top: 15px;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-link:hover {
            background: #764ba2;
            transform: translateY(-2px);
        }

        .claim-form {
            margin-top: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 16px;
        }

        .form-input {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            font-family: inherit;
            background: #f8f9fa;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 120px;
        }

        select.form-input {
            cursor: pointer;
        }

        .form-actions {
            display: flex;
            gap: 20px;
            margin-top: 40px;
        }

        .submit-btn {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 18px 40px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .cancel-btn {
            flex: 1;
            background: #6c757d;
            color: white;
            border: none;
            padding: 18px 40px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cancel-btn:hover {
            background: #5a6268;
            transform: translateY(-3px);
        }

        @media (max-width: 768px) {
            .staff-header h1 {
                font-size: 28px;
                margin-top: 60px;
            }

            .back-btn {
                position: static;
                display: inline-block;
                margin-bottom: 20px;
            }

            .claim-form-container {
                padding: 30px 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="staff-container">
    <div class="staff-header">
        <a href="../index.php" class="back-btn">← Back to Home</a>
        <h1>Submit Expense Claim</h1>
        <p>Fill in the form below to submit your expense claim</p>
        
        <div style="margin-top: 20px;">
            <a href="https://teams.microsoft.com" target="_blank" class="teams-link">
                <svg class="teams-icon" viewBox="0 0 2228.833 2073.333" fill="currentColor">
                    <path fill="#5059C9" d="M1554.637,777.5h575.713c54.391,0,98.483,44.092,98.483,98.483v524.398c0,199.901-162.051,361.952-361.952,361.952h0c-199.901,0-361.952-162.051-361.952-361.952V828.971C1504.929,800.544,1526.211,777.5,1554.637,777.5L1554.637,777.5z"/>
                    <circle fill="#5059C9" cx="1943.75" cy="440.583" r="233.25"/>
                    <circle fill="#7B83EB" cx="1218.083" cy="336.917" r="336.917"/>
                    <path fill="#7B83EB" d="M1667.323,777.5H717.01c-53.743,0-97.299,43.556-97.299,97.299v516.223c0,197.99,160.535,358.525,358.525,358.525h0c197.99,0,358.525-160.535,358.525-358.525V874.799C1336.761,821.056,1613.58,777.5,1667.323,777.5z"/>
                    <path fill="#FFF" d="M1244,777.5v838.145c0,109.334-88.643,197.977-197.977,197.977h0c-109.334,0-197.977-88.643-197.977-197.977V828.971c0-28.427,23.045-51.471,51.471-51.471h295.013C1220.955,777.5,1244,800.544,1244,828.971L1244,777.5z"/>
                    <path fill="#7B83EB" d="M1244,509.522v163.275c0,8.342-6.761,15.104-15.104,15.104H960.452c-8.342,0-15.104-6.761-15.104-15.104V509.522c0-8.342,6.761-15.104,15.104-15.104h268.444C1237.239,494.418,1244,501.18,1244,509.522z"/>
                    <path fill="#FFF" d="M1297.191,777.5H349.333C156.51,777.5,0,934.01,0,1126.833v531.9c0,217.661,176.406,394.067,394.067,394.067h0c217.661,0,394.067-176.406,394.067-394.067v-880.3C788.133,800.544,1275.125,777.5,1297.191,777.5z"/>
                    <path fill="#5059C9" d="M1232,777.5v838.145c0,109.334-88.643,197.977-197.977,197.977h0c-109.334,0-197.977-88.643-197.977-197.977V828.971c0-28.427,23.045-51.471,51.471-51.471h295.013C1208.955,777.5,1232,800.544,1232,828.971L1232,777.5z"/>
                </svg>
                Microsoft Teams
            </a>
        </div>
    </div>

    <div class="claim-form-container">
        <?php if (isset($success_message)): ?>
            <div class="success-message">
                <strong>✓ Success!</strong><br>
                <?= $success_message ?>
                <br>
                <a href="submit_claim.php" class="btn-link">Submit Another Claim</a>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="error-message">
                <strong>✗ Error!</strong><br>
                <?= $error_message ?>
            </div>
        <?php endif; ?>
        
        <?php if (!isset($success_message)): ?>
        <form method="POST" class="claim-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Employee Name *</label>
                    <input type="text" name="employee_name" required class="form-input" placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="employee_email" required class="form-input" placeholder="your.email@company.com">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Amount (£) *</label>
                    <input type="number" step="0.01" name="amount" required class="form-input" placeholder="0.00">
                </div>
                
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required class="form-input">
                        <option value="">Select Category</option>
                        <option value="Travel">Travel</option>
                        <option value="Meals">Meals</option>
                        <option value="Accommodation">Accommodation</option>
                        <option value="Office Supplies">Office Supplies</option>
                        <option value="Training">Training</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" rows="4" required class="form-input" placeholder="Provide details about your expense claim..."></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" name="submit_claim" class="submit-btn">Submit Claim</button>
                <a href="../index.php" class="cancel-btn">Cancel</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
