<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "db.php";

$categoryId = filter_input(INPUT_GET, "category_id", FILTER_VALIDATE_INT);

if (!$categoryId || $categoryId < 1) {
    exit("Invalid category. Please return to the categories page.");
}

// Get category name
$stmt = $conn->prepare(
    "SELECT category_name FROM categories WHERE category_id = ?"
);
$stmt->bind_param("i", $categoryId);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$category) {
    exit("Category not found.");
}

// Get questions
$stmt = $conn->prepare(
    "SELECT question_id, question, option_a, option_b,
            option_c, option_d
     FROM questions
     WHERE category_id = ?
     ORDER BY question_id"
);
$stmt->bind_param("i", $categoryId);
$stmt->execute();
$questions = $stmt->get_result();

if ($questions->num_rows === 0) {
    $stmt->close();
    exit("No questions are available for this category yet.");
}

$totalQuestions = $questions->num_rows;

// Start the timer only once for this category attempt.
// Refreshing the page will not restart the timer.
if (
    !isset($_SESSION["quiz_deadline"]) ||
    !isset($_SESSION["quiz_category_id"]) ||
    (int) $_SESSION["quiz_category_id"] !== $categoryId
) {
    $_SESSION["quiz_category_id"] = $categoryId;
    $_SESSION["quiz_deadline"] = time() + 600;
}

$quizDeadline = (int) $_SESSION["quiz_deadline"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Take Quiz | QuizMaster</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            padding: 20px;
            font-family: Arial, sans-serif;
            color: #f1f5f9;
            background:
                radial-gradient(circle at top left, #123b68 0, transparent 35%),
                #050b18;
        }

        .container {
            max-width: 850px;
            margin: 20px auto;
        }

        .top {
            background: linear-gradient(120deg, #102d50, #0c172b);
            border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 30px;
            border-radius: 18px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .tag {
            display: inline-block;
            padding: 7px 12px;
            margin-bottom: 16px;
            border-radius: 20px;
            color: #67d7ff;
            background: rgba(56, 189, 248, 0.1);
            border: 1px solid rgba(56, 189, 248, 0.2);
            font-size: 12px;
            letter-spacing: 1px;
        }

        .top h1 {
            color: #67d7ff;
            font-size: clamp(25px, 4vw, 32px);
            line-height: 1.4;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .top p {
            color: #a6b7ce;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .question-count {
            display: inline-block;
            color: #e0f2fe;
            background: rgba(2, 132, 199, 0.18);
            border: 1px solid rgba(56, 189, 248, 0.25);
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 14px;
        }

        /* Countdown timer */
        .timer-box {
            display: inline-block;
            margin-top: 18px;
            padding: 12px 18px;
            border: 1px solid #38bdf8;
            border-radius: 10px;
            background: #081426;
            color: #67d7ff;
            font-size: 24px;
            font-weight: bold;
        }

        .timer-label {
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
            color: #a6b7ce;
            font-weight: normal;
        }

        .timer-box.warning {
            color: #f87171;
            border-color: #f87171;
        }

        .question {
            background: rgba(12, 23, 43, 0.96);
            border: 1px solid #1e3552;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 15px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .question:focus-within {
            border-color: rgba(56, 189, 248, 0.65);
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.06);
        }

        .question h3 {
            color: #f1f5f9;
            font-size: 17px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .number {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 32px;
            height: 32px;
            margin-right: 7px;
            border-radius: 9px;
            color: #67d7ff;
            background: rgba(56, 189, 248, 0.12);
            font-size: 14px;
        }

        .option {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 13px 14px;
            margin: 10px 0;
            border: 1px solid #2a405d;
            border-radius: 9px;
            color: #cbd5e1;
            background: #081426;
            cursor: pointer;
            line-height: 1.6;
            transition: background 0.2s, border-color 0.2s;
            overflow-wrap: anywhere;
        }

        .option:hover {
            border-color: #38bdf8;
            background: #10243b;
        }

        .option:has(input:checked) {
            border-color: #38bdf8;
            background: rgba(2, 132, 199, 0.15);
            color: #ffffff;
        }

        .option input {
            margin-top: 4px;
            accent-color: #38bdf8;
            flex-shrink: 0;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .submit {
            border: none;
            background: linear-gradient(90deg, #0284c7, #2563eb);
            color: white;
            padding: 14px 24px;
            border-radius: 9px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 22px rgba(56, 189, 248, 0.25);
        }

        .back {
            color: #67d7ff;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .back:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .note {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 20px;
        }

        footer {
            text-align: center;
            color: #71839c;
            font-size: 13px;
            padding: 25px 10px;
            margin-top: 25px;
            border-top: 1px solid rgba(56, 189, 248, 0.12);
        }

        @media (max-width: 500px) {
            body {
                padding: 12px;
            }

            .container {
                margin-top: 10px;
            }

            .top {
                padding: 23px 19px;
            }

            .question {
                padding: 20px 16px;
            }

            .actions {
                align-items: stretch;
                flex-direction: column;
            }

            .submit {
                width: 100%;
            }

            .back {
                text-align: center;
                padding: 8px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top">
        <span class="tag">✦ QUIZ IN PROGRESS</span>

        <h1>
            📝 <?= htmlspecialchars(
                $category["category_name"],
                ENT_QUOTES,
                "UTF-8"
            ) ?>
        </h1>

        <p>
            Answer all questions before the 10-minute time limit.
            Your quiz will be submitted automatically when time runs out.
        </p>

        <span class="question-count">
            📚 Total Questions: <?= $totalQuestions ?>
        </span>

        <div class="timer-box" id="timerBox">
            <span class="timer-label">⏱️ TIME REMAINING</span>
            <span id="countdown">10:00</span>
            <p id="timerWarning" style="display:none; color:#f87171; margin-top:10px; font-weight:bold;">
    ⚠️ Only 1 minute remaining! Please submit your quiz soon.
</p>
        </div>
    </div>

    <form action="result.php" method="POST" id="quizForm">

        <input type="hidden" name="category_id"
               value="<?= (int) $categoryId ?>">

        <?php
        $number = 1;

        while ($q = $questions->fetch_assoc()):
            $qid = (int) $q["question_id"];
        ?>

            <div class="question">

                <h3>
                    <span class="number"><?= $number ?></span>
                    <?= htmlspecialchars(
                        $q["question"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </h3>

                <?php foreach (["A", "B", "C", "D"] as $letter):
                    $column = "option_" . strtolower($letter);
                ?>

                    <label class="option">

                        <input
                            type="radio"
                            name="answers[<?= $qid ?>]"
                            value="<?= $letter ?>"
                        >

                        <span>
                            <strong><?= $letter ?>.</strong>
                            <?= htmlspecialchars(
                                $q[$column],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>
                        </span>

                    </label>

                <?php endforeach; ?>

            </div>

        <?php
            $number++;
        endwhile;

        $stmt->close();
        ?>

        <div class="actions">
            <button type="submit" class="submit" id="submitButton">
                Submit Quiz →
            </button>

            <a class="back" href="categories.php">
                ← Cancel and Return
            </a>
        </div>

        <p class="note">
            You have 10 minutes for the entire quiz. Review your answers
            and submit before the timer reaches zero.
        </p>

    </form>

    <footer>
        Learn • Practice • Succeed | QuizMaster © <?= date("Y") ?>
    </footer>

</div>

<script>
const deadline = <?= $quizDeadline ?> * 1000;
const timer = document.getElementById("countdown");
const timerBox = document.getElementById("timerBox");
const timeWarning=document.getElementById("timerwarning");
const quizForm = document.getElementById("quizForm");
const submitButton = document.getElementById("submitButton");

let submitted = false;

function updateTimer() {
    const remaining = Math.max(
        0,
        Math.ceil((deadline - Date.now()) / 1000)
    );

    const minutes = Math.floor(remaining / 60);
    const seconds = remaining % 60;

    timer.textContent =
        String(minutes).padStart(2, "0") + ":" +
        String(seconds).padStart(2, "0");

    if (remaining <= 60 && remaining>0) {
        timerBox.classList.add("warning");
        timeWarning.style.display="black";
    }

    if (remaining === 0 && !submitted) {
        submitted = true;

        // Prevent double submission.
        submitButton.disabled = true;
        submitButton.textContent = "Submitting quiz...";

        // Submit the selected answers automatically.
        quizForm.submit();
    }
}

quizForm.addEventListener("submit", function (event) {
    if (submitted) {
        event.preventDefault();
        return;
    }

    submitted = true;
    submitButton.disabled = true;
    submitButton.textContent = "Submitting quiz...";
});

updateTimer();
const timerInterval = setInterval(function () {
    if (submitted) {
        clearInterval(timerInterval);
        return;
    }

    updateTimer();
}, 250);
</script>

</body>
</html>