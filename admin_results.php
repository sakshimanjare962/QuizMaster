<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$sql = "SELECT
            users.name,
            users.email,
            categories.category_name,
            results.score,
            results.total_questions,
            results.quiz_date
        FROM results
        INNER JOIN users
            ON results.user_id = users.user_id
        INNER JOIN categories
            ON results.category_id = categories.category_id
        ORDER BY results.result_id DESC";

$result = $conn->query($sql);

$totalAttempts = 0;
$totalScore = 0;
$totalQuestions = 0;

if ($result) {
    $totalAttempts = $result->num_rows;

    while ($item = $result->fetch_assoc()) {
        $totalScore += (int)$item["score"];
        $totalQuestions += (int)$item["total_questions"];
    }

    $result->data_seek(0);
}

$averagePercentage = $totalQuestions > 0
    ? round(($totalScore / $totalQuestions) * 100, 1)
    : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quiz Results | QuizMaster</title>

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
            max-width: 1250px;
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
            margin-bottom: 26px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 22px;
            background: linear-gradient(135deg, #101f37, #0c192c);
            border: 1px solid #1c4266;
            border-radius: 15px;
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 55px;
            height: 55px;
            font-size: 25px;
            border-radius: 13px;
            background: #102f4c;
            border: 1px solid #17608a;
        }

        .stat-label {
            color: #9bb0cd;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-number {
            color: #35d9ff;
            font-size: 27px;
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
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 13px;
            text-align: left;
            border-bottom: 1px solid #1b2c42;
        }

        th {
            color: #56dcff;
            background: #12243b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            color: #c6d5e9;
            font-size: 13px;
        }

        tbody tr:hover td {
            background: #12253b;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .student-name {
            color: #f1f7ff;
            font-weight: bold;
        }

        .email {
            color: #a9c5e5;
        }

        .category {
            display: inline-block;
            padding: 6px 9px;
            color: #67e4ff;
            background: #102d43;
            border: 1px solid #18516e;
            border-radius: 6px;
            white-space: normal;
        }

        .score {
            color: #53e0b0;
            font-weight: bold;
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

        @media (max-width: 650px) {
            body {
                padding: 18px 12px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .panel {
                padding: 15px;
            }

            .stat-card {
                padding: 17px;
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

    <h1>Student <span>Quiz Results</span> 📊</h1>

    <p class="subtitle">
        Monitor quiz attempts and student performance across categories.
    </p>

    <div class="stats">

        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <div>
                <p class="stat-label">Total Quiz Attempts</p>
                <div class="stat-number">
                    <?php echo $totalAttempts; ?>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🎯</div>
            <div>
                <p class="stat-label">Overall Score Percentage</p>
                <div class="stat-number">
                    <?php echo $averagePercentage; ?>%
                </div>
            </div>
        </div>

    </div>

    <div class="panel">

        <div class="panel-heading">
            <h2>📋 Results Directory</h2>
            <span class="badge">ALL QUIZ RESULTS</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Category</th>
                        <th>Score</th>
                        <th>Total Questions</th>
                        <th>Quiz Date</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($result && $totalAttempts > 0) { ?>

                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td class="student-name">
                                <?php
                                echo htmlspecialchars(
                                    $row["name"] ?? "",
                                    ENT_QUOTES,
                                    "UTF-8"
                                );
                                ?>
                            </td>

                            <td class="email">
                                <?php
                                echo htmlspecialchars(
                                    $row["email"] ?? "",
                                    ENT_QUOTES,
                                    "UTF-8"
                                );
                                ?>
                            </td>

                            <td>
                                <span class="category">
                                    <?php
                                    echo htmlspecialchars(
                                        $row["category_name"] ?? "",
                                        ENT_QUOTES,
                                        "UTF-8"
                                    );
                                    ?>
                                </span>
                            </td>

                            <td class="score">
                                <?php echo (int)$row["score"]; ?>
                            </td>

                            <td>
                                <?php echo (int)$row["total_questions"]; ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $row["quiz_date"] ?? "",
                                    ENT_QUOTES,
                                    "UTF-8"
                                );
                                ?>
                            </td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="6" class="empty">
                            📊 No quiz results available yet.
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
        QuizMaster © 2026 | Admin Results Management
    </div>

</div>
</body>
</html>