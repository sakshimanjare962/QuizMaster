<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "db.php";

$sql = "SELECT category_id, category_name FROM categories ORDER BY category_id";
$result = $conn->query($sql);

if (!$result) {
    die("Unable to load categories. Please check your database tables.");
}

$icons = [
    "C Programming" => "💻",
    "Java" => "☕",
    "DBMS" => "🗄️",
    "Web Technology" => "🌐",
    "Python" => "🐍",
    "Full Stack Development" => "🚀"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quiz Categories | QuizMaster</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            color: #f1f5f9;
            background:
                radial-gradient(circle at top left, #123b68 0, transparent 35%),
                #050b18;
        }

        header {
            background: rgba(8, 20, 38, 0.96);
            border-bottom: 1px solid rgba(56, 189, 248, 0.25);
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        header h2 {
            color: #67d7ff;
            font-size: 26px;
        }

        header a {
            color: #e2eaf6;
            text-decoration: none;
            border: 1px solid #38bdf8;
            padding: 10px 16px;
            border-radius: 8px;
            transition: 0.2s;
        }

        header a:hover {
            background: #0c4a6e;
        }

        main {
            max-width: 1100px;
            margin: 0 auto;
            padding: 45px 22px;
        }

        .intro-section {
            margin-bottom: 32px;
        }

        .tag {
            display: inline-block;
            color: #67d7ff;
            background: rgba(56, 189, 248, 0.1);
            border: 1px solid rgba(56, 189, 248, 0.2);
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 17px;
        }

        h1 {
            color: #ffffff;
            font-size: clamp(27px, 4vw, 36px);
            margin-bottom: 13px;
        }

        h1 span {
            color: #67d7ff;
        }

        .intro {
            color: #a6b7ce;
            line-height: 1.8;
            font-size: 15px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .card {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            background: rgba(12, 23, 43, 0.96);
            border: 1px solid #1e3552;
            padding: 27px 24px;
            border-radius: 17px;
            transition: transform 0.25s, border-color 0.25s,
                        box-shadow 0.25s;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #38bdf8;
            box-shadow: 0 10px 30px rgba(0, 153, 255, 0.1);
        }

        .emoji {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 65px;
            height: 65px;
            border-radius: 16px;
            background: rgba(56, 189, 248, 0.1);
            border: 1px solid rgba(56, 189, 248, 0.2);
            font-size: 34px;
        }

        .card h3 {
            color: #67d7ff;
            font-size: 19px;
            line-height: 1.5;
            margin: 19px 0 10px;
        }

        .card p {
            color: #a6b7ce;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 22px;
            flex-grow: 1;
        }

        .btn {
            display: inline-block;
            text-align: center;
            padding: 12px 17px;
            background: linear-gradient(90deg, #0284c7, #2563eb);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn:hover {
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.25);
        }

        .empty {
            color: #a6b7ce;
            background: rgba(12, 23, 43, 0.96);
            border: 1px solid #1e3552;
            border-radius: 12px;
            padding: 22px;
            line-height: 1.7;
        }

        .back {
            margin-top: 30px;
        }

        footer {
            text-align: center;
            padding: 25px 15px;
            color: #71839c;
            border-top: 1px solid rgba(56, 189, 248, 0.12);
            font-size: 13px;
            margin-top: 15px;
        }

        @media (max-width: 500px) {
            header {
                padding: 18px 20px;
            }

            header h2 {
                font-size: 23px;
            }

            main {
                padding: 30px 16px;
            }

            .card {
                padding: 24px 20px;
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

    <section class="intro-section">
        <span class="tag">✦ EXPLORE • LEARN • GROW</span>

        <h1>Choose Your <span>Quiz</span> 📚</h1>

        <p class="intro">
            Select your favourite subject, answer multiple-choice questions,
            and build your programming and technology knowledge.
            Your next challenge is waiting!
        </p>
    </section>

    <section class="grid">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($category = $result->fetch_assoc()): ?>
                <?php
                    $categoryId = (int)$category["category_id"];
                    $categoryName = $category["category_name"];
                    $icon = $icons[$categoryName] ?? "📝";
                ?>

                <div class="card">

                    <div class="emoji">
                        <?= $icon ?>
                    </div>

                    <h3>
                        <?= htmlspecialchars($categoryName, ENT_QUOTES, "UTF-8") ?>
                    </h3>

                    <p>
                        Practise questions, test your understanding,
                        and improve your skills in this subject.
                    </p>

                    <a class="btn"
                       href="quiz.php?category_id=<?= $categoryId ?>">
                        Start Quiz →
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty">
                No quiz categories are available yet.
                Please check back later.
            </div>

        <?php endif; ?>

    </section>

    <div class="back">
        <a class="btn" href="dashboard.php">← Back to Dashboard</a>
    </div>

</main>

<footer>
    Learn • Practice • Succeed | QuizMaster © <?= date("Y") ?>
</footer>

</body>
</html>