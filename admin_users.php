<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$sql = "SELECT user_id, name, email, created_at
        FROM users
        ORDER BY user_id DESC";

$result = $conn->query($sql);

$totalStudents = $result ? $result->num_rows : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Students | QuizMaster</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            padding: 30px 18px;
            font-family: Arial, sans-serif;
            color: #eaf4ff;
            background:
                radial-gradient(ellipse at top left, #102e59 0%, transparent 45%),
                linear-gradient(135deg, #050b18, #0a1428 55%, #07101f);
        }

        .container {
            width: 100%;
            max-width: 1150px;
            margin: 20px auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .brand {
            color: #35d9ff;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .admin-label {
            color: #a7bad6;
            font-size: 13px;
            padding: 9px 14px;
            border: 1px solid #263d5c;
            background: #101e34;
            border-radius: 20px;
        }

        .heading {
            margin-bottom: 25px;
        }

        h1 {
            font-size: clamp(25px, 4vw, 34px);
            margin-bottom: 10px;
            color: #f4f9ff;
        }

        h1 span {
            color: #35d9ff;
        }

        .subtitle {
            color: #91a8c7;
            line-height: 1.6;
        }

        .summary {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 23px;
            margin-bottom: 25px;
            border-radius: 16px;
            border: 1px solid #1c4266;
            background: linear-gradient(135deg, #101f37, #0c192c);
            box-shadow: 0 8px 30px #00000020;
        }

        .summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 58px;
            height: 58px;
            border-radius: 14px;
            font-size: 27px;
            background: #102f4c;
            border: 1px solid #17608a;
        }

        .summary-label {
            color: #9bb0cd;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .summary-number {
            color: #35d9ff;
            font-size: 30px;
            font-weight: bold;
        }

        .panel {
            padding: 24px;
            border-radius: 16px;
            background: #0d192b;
            border: 1px solid #1d3552;
            box-shadow: 0 12px 35px #00000025;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        h2 {
            font-size: 19px;
            color: #eaf4ff;
        }

        .badge {
            font-size: 12px;
            padding: 7px 11px;
            border-radius: 20px;
            color: #35d9ff;
            background: #102d43;
            border: 1px solid #18516e;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #20344e;
            border-radius: 10px;
        }

        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 14px;
            text-align: left;
            border-bottom: 1px solid #1b2c42;
        }

        th {
            color: #56dcff;
            background: #12243b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.7px;
        }

        td {
            color: #c6d5e9;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        tbody tr {
            transition: background 0.2s ease;
        }

        tbody tr:hover td {
            background: #12253b;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .student-id {
            color: #35d9ff;
            font-weight: bold;
        }

        .student-name {
            color: #f1f7ff;
            font-weight: bold;
        }

        .email {
            color: #a9c5e5;
        }

        .empty {
            text-align: center;
            padding: 35px 15px;
            color: #9bb0cd;
        }

        .back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 25px;
            padding: 12px 18px;
            color: #06111f;
            background: #35d9ff;
            border: 1px solid #35d9ff;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .back:hover {
            background: #8ceaff;
            box-shadow: 0 0 20px #35d9ff35;
            transform: translateY(-2px);
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #637b9b;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px 12px;
            }

            .panel {
                padding: 15px;
            }

            .summary {
                padding: 18px;
            }

            th, td {
                padding: 13px 11px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="topbar">
        <div class="brand">⚡ QUIZMASTER</div>
        <div class="admin-label">🛡️ Admin Panel</div>
    </div>

    <div class="heading">
        <h1>Manage <span>Students</span> 👨‍🎓</h1>
        <p class="subtitle">
            View and monitor students registered on your QuizMaster platform.
        </p>
    </div>

    <div class="summary">
        <div class="summary-icon">👥</div>

        <div>
            <p class="summary-label">Total Registered Students</p>
            <div class="summary-number">
                <?php echo $totalStudents; ?>
            </div>
        </div>
    </div>

    <div class="panel">

        <div class="panel-heading">
            <h2>📋 Student Directory</h2>
            <span class="badge">REGISTERED USERS</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Email Address</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($result && $result->num_rows > 0) { ?>

                    <?php while ($student = $result->fetch_assoc()) { ?>
                        <tr>
                            <td class="student-id">
                                #<?php echo (int)$student["user_id"]; ?>
                            </td>

                            <td class="student-name">
                                <?php
                                echo htmlspecialchars(
                                    $student["name"] ?? "",
                                    ENT_QUOTES,
                                    "UTF-8"
                                );
                                ?>
                            </td>

                            <td class="email">
                                <?php
                                echo htmlspecialchars(
                                    $student["email"] ?? "",
                                    ENT_QUOTES,
                                    "UTF-8"
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $student["created_at"] ?? "",
                                    ENT_QUOTES,
                                    "UTF-8"
                                );
                                ?>
                            </td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="4" class="empty">
                            🎓 No registered students found yet.
                        </td>
                    </tr>

                <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

    <a href="admin_dashboard.php" class="back">
        ← Back to Admin Dashboard
    </a>

    <div class="footer">
        QuizMaster © 2026 | Admin Management System
    </div>

</div>

</body>
</html>