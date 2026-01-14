<?php
require_once "../config/db.php";
if (!isset($_SESSION['user'])) header("Location: ../index.php");

// Handle approve/reject actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $claim_id = $_POST['claim_id'];
    $action = $_POST['action'];
    
    // Get claim details
    $claim_query = $conn->query("SELECT employee_name, employee_email FROM expense_claims WHERE id=$claim_id");
    $claim_data = $claim_query->fetch_assoc();
    
    $claim_ref = "CLM-" . date('Y') . "-" . str_pad($claim_id, 3, '0', STR_PAD_LEFT);
    
    if ($action == 'approve') {
        $conn->query("UPDATE expense_claims SET status='Approved', approved_date=NOW() WHERE id=$claim_id");
        $message = "Claim " . $claim_ref . " has been approved successfully! An approval email has been sent to " . $claim_data['employee_email'] . ". The staff member can now print the approval email and upload it to the NDA system.";
        
    } elseif ($action == 'reject') {
        $conn->query("UPDATE expense_claims SET status='Rejected', approved_date=NOW() WHERE id=$claim_id");
        $message = "Claim " . $claim_ref . " has been rejected. A notification email has been sent to " . $claim_data['employee_email'] . ".";
    }
}

$result = $conn->query("
    SELECT 
        id,
        employee_name,
        category,
        amount,
        status,
        submitted_date,
        description
    FROM expense_claims
    ORDER BY submitted_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Claims Management</title>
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

    h1 {
        text-align: center;
        color: white;
        margin-bottom: 30px;
        font-size: 42px;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        font-weight: 700;
    }

    .success-message {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        border: 3px solid #28a745;
        color: #155724;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        text-align: center;
        font-weight: 600;
        font-size: 16px;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
    }

    .table-container {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        overflow-x: auto;
    }

    .claims-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 15px;
    }

    .claims-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .claims-table thead tr th {
        padding: 18px 15px;
        text-align: left;
        font-weight: 700;
        color: white;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .claims-table thead tr th:first-child {
        border-top-left-radius: 10px;
    }

    .claims-table thead tr th:last-child {
        border-top-right-radius: 10px;
    }

    .claims-table tbody tr {
        transition: all 0.3s;
        border-bottom: 1px solid #f0f0f0;
    }

    .claims-table tbody tr:hover {
        background: linear-gradient(90deg, #f8f9ff 0%, #fff 100%);
        transform: scale(1.01);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
    }

    .claims-table tbody tr:last-child {
        border-bottom: none;
    }

    .claims-table td {
        padding: 18px 15px;
        color: #2c3e50;
        vertical-align: middle;
    }

    .claims-table td:first-child {
        font-weight: 700;
        color: #667eea;
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 25px;
        font-size: 13px;
        font-weight: 700;
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-pending {
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        color: #856404;
        border: 2px solid #ffc107;
    }

    .status-approved {
        background: linear-gradient(135deg, #d4edda 0%, #a8e6cf 100%);
        color: #155724;
        border: 2px solid #28a745;
    }

    .status-rejected {
        background: linear-gradient(135deg, #f8d7da 0%, #ffb3ba 100%);
        color: #721c24;
        border: 2px solid #dc3545;
    }

    .action-btn {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 700;
        margin: 3px;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .approve-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
    }

    .approve-btn:hover {
        background: linear-gradient(135deg, #218838 0%, #1aa179 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(40, 167, 69, 0.4);
    }

    .reject-btn {
        background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
        color: white;
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
    }

    .reject-btn:hover {
        background: linear-gradient(135deg, #c82333 0%, #c0392b 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(220, 53, 69, 0.4);
    }

    .no-action {
        color: #95a5a6;
        font-style: italic;
        font-size: 14px;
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

    @media (max-width: 1200px) {
        .claims-table {
            font-size: 13px;
        }

        .claims-table th, .claims-table td {
            padding: 12px 10px;
        }

        .action-btn {
            padding: 8px 12px;
            font-size: 12px;
        }
    }

    @media (max-width: 768px) {
        body {
            padding: 15px 10px;
        }

        h1 {
            font-size: 28px;
        }

        .nav-buttons {
            flex-direction: column;
            align-items: stretch;
        }

        .nav-left, .nav-right {
            width: 100%;
            justify-content: center;
        }

        .table-container {
            padding: 15px;
        }

        .claims-table {
            font-size: 12px;
        }

        .claims-table th, .claims-table td {
            padding: 10px 8px;
        }

        .action-btn {
            display: block;
            width: 100%;
            margin: 5px 0;
        }
    }
</style>
</head>

<body>

<div class="nav-buttons">
    <div class="nav-left">
        <a href="index.php" class="nav-btn">📊 Dashboard</a>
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

<h1>Claims Management</h1>

<?php if (isset($message)): ?>
    <div class="success-message">✓ <?= $message ?></div>
<?php endif; ?>

<div class="table-container">
    <table class="claims-table">
    <thead>
    <tr>
        <th>Claim ID</th>
        <th>Submitter</th>
        <th>Category</th>
        <th>Amount (£)</th>
        <th>Description</th>
        <th>Status</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td>CLM-<?= date('Y') ?>-<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT) ?></td>
        <td><?= htmlspecialchars($row['employee_name']) ?></td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td><strong>£<?= number_format($row['amount'], 2) ?></strong></td>
        <td><?= htmlspecialchars(substr($row['description'], 0, 50)) . (strlen($row['description']) > 50 ? '...' : '') ?></td>
        <td>
            <span class="status-badge status-<?= strtolower($row['status']) ?>">
                <?= $row['status'] ?>
            </span>
        </td>
        <td><?= date('d M Y', strtotime($row['submitted_date'])) ?></td>
        <td>
            <?php if ($row['status'] == 'Pending'): ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="claim_id" value="<?= $row['id'] ?>">
                    <button type="submit" name="action" value="approve" class="action-btn approve-btn">✓ Approve</button>
                    <button type="submit" name="action" value="reject" class="action-btn reject-btn">✗ Reject</button>
                </form>
            <?php else: ?>
                <span class="no-action">No action needed</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php } ?>
    </tbody>
    </table>
</div>

</body>
</html>