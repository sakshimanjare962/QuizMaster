<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: categories.php");
    exit;
}

$categoryId = filter_input(
    INPUT_POST,
    "category_id",
    FILTER_VALIDATE_INT
);

$answers = $_POST["answers"] ?? [];

if (
    !$categoryId ||
    $categoryId < 1 ||
    !is_array($answers)
) {
    exit("Invalid quiz submission. Please try again.");
}

// Verify that a quiz attempt was started.
if (
    !isset($_SESSION["quiz_deadline"]) ||
    !isset($_SESSION["quiz_category_id"]) ||
    (int) $_SESSION["quiz_category_id"] !== $categoryId
) {
    exit("Your quiz session has expired. Please start a new quiz.");
}

$deadline = (int) $_SESSION["quiz_deadline"];

// Allow a short network delay for automatic submission.
if (time() > $deadline + 10) {
    unset(
        $_SESSION["quiz_deadline"],
        $_SESSION["quiz_category_id"]
    );

    exit(
        "Your quiz time has expired. " .
        "Please return to categories and start another quiz."
    );
}

// Get category information.
$stmt = $conn->prepare(
    "SELECT category_name
     FROM categories
     WHERE category_id = ?"
);

$stmt->bind_param("i", $categoryId);
$stmt->execute();

$category = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$category) {
    exit("Category not found.");
}

// Get the correct answers from the database.
$stmt = $conn->prepare(
    "SELECT question_id, correct_answer
     FROM questions
     WHERE category_id = ?
     ORDER BY question_id"
);

$stmt->bind_param("i", $categoryId);
$stmt->execute();

$questionResult = $stmt->get_result();

$total = 0;
$score = 0;

while ($question = $questionResult->fetch_assoc()) {
    $total++;

    $questionId = (string) $question["question_id"];

    $correct = strtoupper(
        trim((string) $question["correct_answer"])
    );

    $selected = strtoupper(
        trim((string) ($answers[$questionId] ?? ""))
    );

    // Count only valid A/B/C/D answers.
    if (
        in_array($correct, ["A", "B", "C", "D"], true) &&
        $selected === $correct
    ) {
        $score++;
    }
}

$stmt->close();

if ($total === 0) {
    exit("No questions are available for this category.");
}

// Save the student's result.
$userId = (int) $_SESSION["user_id"];

$stmt = $conn->prepare(
    "INSERT INTO results
        (user_id, category_id, score, total_questions)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "iiii",
    $userId,
    $categoryId,
    $score,
    $total
);

if (!$stmt->execute()) {
    $stmt->close();

    exit("Could not save your result. Please try again.");
}

$stmt->close();

// Clear the timer after successfully saving the result.
// This prevents the same attempt from being submitted again
// after the timer has been cleared.
unset(
    $_SESSION["quiz_deadline"],
    $_SESSION["quiz_category_id"]
);

$percentage = round(($score / $total) * 100);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Result | QuizMaster</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            color: #f1f5ff;
            background:
                radial-gradient(ellipse at top, #142b58 0%, transparent 55%),
                linear-gradient(135deg, #050b1b, #0a1530 55%, #061024);
        }

        .result {
            width: 100%;
            max-width: 520px;
            padding: 40px 28px;
            text-align: center;
            background: rgba(13, 27, 56, 0.96);
            border: 1px solid rgba(56, 189, 248, 0.45);
            border-radius: 22px;
            box-shadow:
                0 0 30px rgba(0, 153, 255, 0.13),
                0 20px 50px rgba(0, 0, 0, 0.35);
        }

        .icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.45);
            border-radius: 50%;
            box-shadow: 0 0 24px rgba(56, 189, 248, 0.16);
        }

        h1 {
            margin-bottom: 14px;
            color: #67e8f9;
            font-size: 28px;
        }

        p {
            margin: 12px 0;
            color: #bdcbe5;
            line-height: 1.7;
        }

        .subject {
            margin-top: 20px;
            padding: 13px;
            background: rgba(7, 17, 38, 0.8);
            border: 1px solid #243c62;
            border-radius: 12px;
        }

        .subject strong {
            color: #7dd3fc;
        }

        .score {
            margin: 24px 0 10px;
            color: #67e8f9;
            font-size: 48px;
            font-weight: bold;
            text-shadow: 0 0 18px rgba(34, 211, 238, 0.22);
        }

        .percentage {
            display: inline-block;
            margin: 8px 0;
            padding: 9px 20px;
            color: #a5f3fc;
            background: rgba(6, 182, 212, 0.12);
            border: 1px solid rgba(34, 211, 238, 0.35);
            border-radius: 30px;
            font-weight: bold;
        }

        .message {
            margin: 18px 0 25px;
            color: #e0eaff;
            font-size: 16px;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .btn {
            display: inline-block;
            padding: 12px 17px;
            color: #061024;
            background: linear-gradient(135deg, #67e8f9, #38bdf8);
            text-decoration: none;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            border: 1px solid transparent;
            border-radius: 9px;
            transition: 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            background: #a5f3fc;
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.3);
        }

        .btn.secondary {
            color: #c9eaff;
            background: #132747;
            border-color: #31527e;
        }

        .btn.secondary:hover {
            background: #1c385f;
        }

        .footer {
            margin-top: 28px;
            color: #7185a8;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .result {
                padding: 30px 18px;
            }

            h1 {
                font-size: 24px;
            }

            .score {
                font-size: 42px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <main class="result">
        <div class="icon">🎓</div>

        <h1>Quiz Completed!</h1>

        <p>
            Well done,
            <?= htmlspecialchars(
                $_SESSION["name"] ?? "Student",
                ENT_QUOTES,
                "UTF-8"
            ) ?>! 🎉
        </p>

        <div class="subject">
            Subject:
            <strong>
                <?= htmlspecialchars(
                    $category["category_name"],
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>
            </strong>
        </div>

        <div class="score">
            <?= $score ?> / <?= $total ?>
        </div>

        <div class="percentage">
            Your Score: <?= $percentage ?>%
        </div>

        <p class="message">
            <?= $percentage >= 80
                ? "Excellent work! Keep shining! 🌟"
                : ($percentage >= 50
                    ? "Good effort! Keep practising! 💪"
                    : "Every attempt helps you learn. Try again! 📚") ?>
        </p>

        <div class="buttons">
            <a class="btn" href="categories.php">
                🔄 Try Another Quiz
            </a>

            <a class="btn secondary" href="my_results.php">
                📊 My Results
            </a>

            <a class="btn secondary" href="dashboard.php">
                🏠 Dashboard
            </a>
        </div>

        <div class="footer">
            QuizMaster · Learn, Practise, Achieve
        </div>
    </main>
</body>
</html>