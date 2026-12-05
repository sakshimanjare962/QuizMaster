<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$name = $_SESSION["name"] ?? "Student";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard | QuizMaster</title>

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
            background: rgba(8, 20, 38, 0.95);
            border-bottom: 1px solid rgba(56, 189, 248, 0.25);
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            color: #67d7ff;
            font-size: 27px;
        }

        .logout {
            color: #f1f5f9;
            text-decoration: none;
            border: 1px solid #38bdf8;
            padding: 10px 18px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .logout:hover {
            background: #0c4a6e;
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.2);
        }

        main {
            max-width: 1100px;
            margin: 0 auto;
            padding: 45px 22px;
        }

        .welcome {
            background: linear-gradient(
                120deg,
                rgba(14, 40, 72, 0.95),
                rgba(12, 23, 43, 0.95)
            );
            border: 1px solid rgba(56, 189, 248, 0.25);
            border-radius: 20px;
            padding: 35px;
            margin-bottom: 35px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
        }

        .welcome .tag {
            display: inline-block;
            color: #67d7ff;
            background: rgba(56, 189, 248, 0.1);
            border: 1px solid rgba(56, 189, 248, 0.2);
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .welcome h1 {
            color: #ffffff;
            font-size: clamp(26px, 4vw, 36px);
            margin-bottom: 14px;
            overflow-wrap: anywhere;
        }

        .welcome h1 span {
            color: #67d7ff;
        }

        .welcome p {
            color: #a6b7ce;
            line-height: 1.8;
            font-size: 15px;
        }

        .section-title {
            color: #e2eaf6;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .cards {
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
            padding: 28px 24px;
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
            width: 62px;
            height: 62px;
            background: rgba(56, 189, 248, 0.1);
            border: 1px solid rgba(56, 189, 248, 0.2);
            border-radius: 15px;
            font-size: 32px;
        }

        .card h3 {
            color: #67d7ff;
            font-size: 20px;
            margin: 20px 0 12px;
        }

        .card p {
            color: #a6b7ce;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 24px;
            flex-grow: 1;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            text-align: center;
            background: linear-gradient(90deg, #0284c7, #2563eb);
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn:hover {
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.25);
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            padding: 25px 15px;
            color: #71839c;
            border-top: 1px solid rgba(56, 189, 248, 0.12);
            font-size: 13px;
            margin-top: 20px;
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

            .welcome {
                padding: 25px 20px;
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
        <a class="logout" href="logout.php">Logout ↗</a>
    </header>

    <main>

        <section class="welcome">
            <span class="tag">✦ STUDENT DASHBOARD</span>

            <h1>
                Welcome, <span><?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?></span>! 👋
            </h1>

            <p>
                Ready to learn something new? Explore your subjects,
                challenge yourself with quizzes, and track your progress.
                Your learning journey starts here!
            </p>
        </section>

        <h2 class="section-title">Your Learning Space</h2>

        <section class="cards">

            <div class="card">
                <div class="emoji">📝</div>

                <h3>Start Quiz</h3>

                <p>
                    Challenge yourself with multiple-choice questions
                    and test what you know.
                </p>

                <a class="btn" href="categories.php">Start Now →</a>
            </div>

            <div class="card">
                <div class="emoji">🏆</div>

                <h3>My Results</h3>

                <p>
                    Review your previous quiz scores and see how
                    your learning journey is progressing.
                </p>

                <a class="btn" href="my_results.php">View Results →</a>
            </div>

            <div class="card">
                <div class="emoji">📚</div>

                <h3>Quiz Categories</h3>

                <p>
                    Explore C Programming, Java, DBMS, Web Technology,
                    Python, and Full Stack Development.
                </p>

                <a class="btn" href="categories.php">Explore Subjects →</a>
            </div>

        </section>

    </main>

    <footer>
        Learn • Practice • Succeed | QuizMaster © <?= date("Y") ?>
    </footer>

</body>
</html>