<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "db.php";

$userId = (int)$_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT c.category_name, r.score, r.total_questions, r.quiz_date
     FROM results r
     JOIN categories c ON r.category_id = c.category_id
     WHERE r.user_id = ?
     ORDER BY r.quiz_date DESC, r.result_id DESC"
);

$stmt->bind_param("i", $userId);
$stmt->execute();
$results = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results | QuizMaster</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: #edf5ff;
            background:
                radial-gradient(ellipse at top, #142b58 0%, transparent 55%),
                linear-gradient(135deg, #050b1b, #0a1530 55%, #061024);
        }

        header {
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: rgba(8, 19, 42, 0.95);
            border-bottom: 1px solid #243d65;
        }

        header h2 {
            color: #67e8f9;
            font-size: 24px;
        }

        header a {
            padding: 10px 15px;
            color: #c9eaff;
            background: #132747;
            border: 1px solid #31527e;
            border-radius: 9px;
            text-decoration: none;
            transition: 0.2s;
        }

        header a:hover {
            background: #1c385f;
            border-color: #67e8f9;
        }

        main {
            width: 100%;
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .heading {
            margin-bottom: 25px;
        }

        h1 {
            margin-bottom: 12px;
            color: #67e8f9;
            font-size: 30px;
        }

        .heading p {
            color: #a9bad7;
            line-height: 1.7;
        }

        .table-box {
            margin-top: 25px;
            padding: 22px;
            background: rgba(13, 27, 56, 0.96);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.22);
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 560px;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 14px;
            text-align: left;
            border-bottom: 1px solid #243653;
        }

        th {
            color: #67e8f9;
            background: #102343;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            color: #d5e3f8;
            font-size: 14px;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: rgba(56, 189, 248, 0.07);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .score {
            color: #7dd3fc;
            font-weight: bold;
            white-space: nowrap;
        }

        .percentage {
            display: inline-block;
            min-width: 60px;
            padding: 7px 10px;
            text-align: center;
            color: #a5f3fc;
            background: rgba(6, 182, 212, 0.12);
            border: 1px solid rgba(34, 211, 238, 0.25);
            border-radius: 20px;
            font-weight: bold;
        }

        .empty {
            padding: 45px 20px;
            text-align: center;
        }

        .empty .empty-icon {
            margin-bottom: 15px;
            font-size: 48px;
        }

        .empty h3 {
            margin-bottom: 12px;
            color: #67e8f9;
            font-size: 22px;
        }

        .empty p {
            color: #a9bad7;
            line-height: 1.7;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 13px 19px;
            color: #061024;
            background: linear-gradient(135deg, #67e8f9, #38bdf8);
            border: 1px solid transparent;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            background: #a5f3fc;
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.25);
        }

        footer {
            padding: 20px;
            color: #7185a8;
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            header h2 {
                font-size: 21px;
            }

            main {
                margin: 22px auto;
                padding: 16px;
            }

            h1 {
                font-size: 25px;
            }

            .table-box {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>🎓 QuizMaster</h2>
    <a href="dashboard.php">← Dashboard</a>
</header>

<main>
    <div class="heading">
        <h1>🏆 My Quiz Results</h1>
        <p>Track your progress, review your scores, and keep learning!</p>
    </div>

    <div class="table-box">
        <?php if ($results->num_rows > 0): ?>

            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = $results->fetch_assoc()):
                    $total = (int)$row["total_questions"];
                    $score = (int)$row["score"];

                    $percentage = $total > 0
                        ? round(($score / $total) * 100)
                        : 0;
                ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars(
                                $row["category_name"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>
                        </td>

                        <td class="score">
                            <?= $score ?> / <?= $total ?>
                        </td>

                        <td>
                            <span class="percentage">
                                <?= $percentage ?>%
                            </span>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $row["quiz_date"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>

        <?php else: ?>

            <div class="empty">
                <div class="empty-icon">📚</div>
                <h3>No Quiz Results Yet!</h3>
                <p>Complete your first quiz and your results will appear here.</p>
            </div>

        <?php endif; ?>
    </div>

    <a class="btn" href="categories.php">🚀 Take Another Quiz</a>
</main>

<footer>
    QuizMaster · Learn, Practise, Achieve
</footer>

</body>
</html>

<?php
$stmt->close();
?>