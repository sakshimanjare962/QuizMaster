<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";
$error = "";

// Delete a question
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["delete_question"])) {

    $question_id = filter_input(
        INPUT_POST,
        "question_id",
        FILTER_VALIDATE_INT
    );

    if ($question_id && $question_id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM questions WHERE question_id = ?"
        );
        $stmt->bind_param("i", $question_id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $message = "Question deleted successfully!";
        } else {
            $error = "Question could not be deleted.";
        }

        $stmt->close();
    } else {
        $error = "Invalid question ID.";
    }
}

// Add a question
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["add_question"])) {

    $category_id = filter_input(
        INPUT_POST,
        "category_id",
        FILTER_VALIDATE_INT
    );

    $question = trim($_POST["question"] ?? "");
    $a = trim($_POST["option_a"] ?? "");
    $b = trim($_POST["option_b"] ?? "");
    $c = trim($_POST["option_c"] ?? "");
    $d = trim($_POST["option_d"] ?? "");
    $answer = strtoupper(trim($_POST["correct_answer"] ?? ""));

    if (!$category_id || $question === "" ||
        $a === "" || $b === "" || $c === "" || $d === "" ||
        !in_array($answer, ["A", "B", "C", "D"], true)) {

        $error = "Please fill every field and select a valid answer.";
    } else {
        // Confirm that the selected category exists.
        $check = $conn->prepare(
            "SELECT category_id FROM categories WHERE category_id = ?"
        );
        $check->bind_param("i", $category_id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows === 0) {
            $error = "Please select a valid category.";
        }

        $check->close();

        if ($error === "") {
            $stmt = $conn->prepare(
                "INSERT INTO questions
                (category_id, question, option_a, option_b,
                 option_c, option_d, correct_answer)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "issssss",
                $category_id,
                $question,
                $a,
                $b,
                $c,
                $d,
                $answer
            );

            if ($stmt->execute()) {
                $message = "Question added successfully!";
            } else {
                $error = "Unable to add question. Please check the database.";
            }

            $stmt->close();
        }
    }
}

// Load categories
$categories = $conn->query(
    "SELECT category_id, category_name
     FROM categories
     ORDER BY category_id"
);

if (!$categories) {
    die("Could not load categories. Please check your database.");
}

// Save category options so the dropdown and question list can both use them.
$categoryList = $categories->fetch_all(MYSQLI_ASSOC);

// Load questions
$questions = $conn->query(
    "SELECT q.question_id, q.question, q.option_a, q.option_b,
            q.option_c, q.option_d, q.correct_answer,
            c.category_name
     FROM questions q
     JOIN categories c ON q.category_id = c.category_id
     ORDER BY q.question_id DESC"
);

if (!$questions) {
    die("Could not load questions. Please check your database.");
}

$totalQuestions = $questions->num_rows;
$totalCategories = count($categoryList);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Questions | QuizMaster</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

:root {
    --bg: #070b18;
    --panel: #10182b;
    --blue: #20cfff;
    --text: #edf5ff;
    --muted: #98a9c6;
    --border: rgba(64, 163, 255, 0.2);
    --danger: #ff7187;
}

body {
    font-family: "Segoe UI", Arial, sans-serif;
    background:
        radial-gradient(ellipse at top left, #10244b 0%, transparent 42%),
        radial-gradient(ellipse at bottom right, #101d3a 0%, transparent 38%),
        var(--bg);
    color: var(--text);
    min-height: 100vh;
}

header {
    padding: 22px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    background: rgba(9, 15, 32, 0.96);
    border-bottom: 1px solid var(--border);
}

.brand {
    color: var(--blue);
    font-size: 22px;
    font-weight: 800;
}

header a {
    color: var(--text);
    text-decoration: none;
    font-size: 14px;
}

header a:hover,
.back:hover {
    color: var(--blue);
}

.container {
    max-width: 1200px;
    margin: 35px auto;
    padding: 0 22px 40px;
}

.back {
    display: inline-block;
    color: var(--blue);
    text-decoration: none;
    margin-bottom: 25px;
    font-size: 14px;
}

.page-heading {
    margin-bottom: 25px;
}

.page-heading h1 {
    font-size: clamp(26px, 4vw, 35px);
    margin-bottom: 10px;
}

.page-heading h1 span {
    color: var(--blue);
    text-shadow: 0 0 18px rgba(32, 207, 255, 0.25);
}

.page-heading p,
.small {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.7;
}

/* Summary cards */
.stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card {
    padding: 22px;
    border-radius: 15px;
    background: linear-gradient(145deg, #14213c, #0e1629);
    border: 1px solid var(--border);
    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.18);
}

.stat-icon {
    font-size: 25px;
    margin-bottom: 10px;
}

.stat-card h2 {
    color: var(--blue);
    font-size: 29px;
    margin-bottom: 5px;
}

.stat-card p {
    color: var(--muted);
    font-size: 13px;
}

/* Content panels */
.panel {
    background: rgba(16, 24, 43, 0.96);
    border: 1px solid var(--border);
    border-radius: 17px;
    padding: 27px;
    margin-bottom: 25px;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
}

.panel-heading {
    margin-bottom: 20px;
}

.panel-heading h2 {
    font-size: 21px;
    margin-bottom: 8px;
}

/* Form controls */
label {
    display: block;
    margin-top: 17px;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
}

input[type="text"],
select,
textarea {
    display: block;
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #2b3d5d;
    border-radius: 9px;
    background: #080f20;
    color: var(--text);
    font: inherit;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

input:focus,
select:focus,
textarea:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(32, 207, 255, 0.1);
}

select option {
    background: #10182b;
    color: var(--text);
}

textarea {
    min-height: 90px;
    resize: vertical;
}

input::placeholder,
textarea::placeholder {
    color: #71819d;
}

/* Two-column option fields */
.options-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0 18px;
}

/* Buttons */
button {
    border: none;
    border-radius: 9px;
    padding: 12px 17px;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s, background 0.2s;
}

button:hover {
    transform: translateY(-2px);
}

.add-btn {
    margin-top: 22px;
    color: #04111f;
    background: linear-gradient(100deg, #20cfff, #3298ff);
    box-shadow: 0 0 18px rgba(32, 207, 255, 0.14);
}

.add-btn:hover {
    box-shadow: 0 0 24px rgba(32, 207, 255, 0.3);
}

.delete-btn {
    color: #ff8194;
    background: rgba(255, 93, 117, 0.1);
    border: 1px solid rgba(255, 93, 117, 0.3);
    padding: 9px 12px;
}

.delete-btn:hover {
    background: rgba(255, 93, 117, 0.2);
}

/* Success and error alerts */
.alert {
    padding: 15px 17px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
    line-height: 1.5;
}

.message {
    color: #7af0bd;
    background: rgba(30, 201, 130, 0.09);
    border: 1px solid rgba(30, 201, 130, 0.25);
}

.error {
    color: #ff9aaa;
    background: rgba(255, 93, 117, 0.09);
    border: 1px solid rgba(255, 93, 117, 0.25);
}

/* Existing questions table */
.table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 11px;
}

table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

th,
td {
    padding: 15px;
    text-align: left;
    vertical-align: top;
    border-bottom: 1px solid rgba(64, 163, 255, 0.12);
    font-size: 13px;
    line-height: 1.65;
}

th {
    background: #17243d;
    color: var(--blue);
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

td {
    color: #dce7fa;
}

tbody tr {
    background: rgba(8, 15, 32, 0.35);
}

tbody tr:hover {
    background: rgba(32, 207, 255, 0.045);
}

tbody tr:last-child td {
    border-bottom: none;
}

.question-text {
    display: block;
    color: #ffffff;
    font-size: 14px;
    margin-bottom: 9px;
}

.option-line {
    display: block;
    margin-top: 3px;
    color: #b9c9e2;
}

.answer-badge {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    color: var(--blue);
    background: rgba(32, 207, 255, 0.09);
    border: 1px solid rgba(32, 207, 255, 0.2);
    font-weight: 800;
}

.id-badge {
    color: var(--muted);
    font-weight: 700;
}

.empty {
    text-align: center;
    color: var(--muted);
    padding: 30px 15px;
}

footer {
    padding: 22px;
    text-align: center;
    color: #7284a2;
    font-size: 12px;
    border-top: 1px solid rgba(64, 163, 255, 0.1);
}

/* Mobile layout */
@media (max-width: 650px) {
    header {
        padding: 18px 5%;
    }

    .brand {
        font-size: 19px;
    }

    .container {
        margin-top: 25px;
        padding: 0 14px 28px;
    }

    .panel {
        padding: 19px 15px;
    }

    .options-grid {
        grid-template-columns: 1fr;
    }

    .stats {
        gap: 12px;
    }

    .stat-card {
        padding: 16px;
    }

    .stat-card h2 {
        font-size: 25px;
    }
}
</style>
</head>

<body>

<header>
    <div class="brand">⚡ QuizMaster Admin</div>
    <a href="admin_dashboard.php">← Back to Dashboard</a>
</header>

<main class="container">

    <a class="back" href="admin_dashboard.php">
        ← Return to Admin Dashboard
    </a>

    <div class="page-heading">
        <h1>Manage <span>Questions</span> 📝</h1>
        <p>Add, organize, and review the multiple-choice questions in your quizzes.</p>
    </div>

    <?php if ($message !== ""): ?>
        <div class="alert message" role="status">
            ✅ <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <div class="alert error" role="alert">
            ⚠️ <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <h2><?= (int)$totalQuestions ?></h2>
            <p>Total Questions</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <h2><?= (int)$totalCategories ?></h2>
            <p>Available Categories</p>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <h2>➕ Add New Question</h2>
            <p class="small">
                Choose a category, enter the question and four options,
                then select the correct answer.
            </p>
        </div>

        <?php if (count($categoryList) === 0): ?>
            <div class="alert error">
                No categories are available. Add a category first from
                <a href="admin_categories.php" style="color:#20cfff;">
                    Manage Categories
                </a>.
            </div>
        <?php else: ?>

        <form method="POST" action="admin_questions.php">

            <label for="category_id">Quiz Category</label>
            <select name="category_id" id="category_id" required>
                <option value="">Choose a category</option>

                <?php foreach ($categoryList as $cat): ?>
                    <option value="<?= (int)$cat["category_id"] ?>">
                        <?= htmlspecialchars(
                            $cat["category_name"],
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="question">Question</label>
            <textarea
                name="question"
                id="question"
                placeholder="Type your question here..."
                required
            ></textarea>

            <div class="options-grid">
                <div>
                    <label for="option_a">Option A</label>
                    <input
                        type="text"
                        name="option_a"
                        id="option_a"
                        placeholder="Enter option A"
                        required
                    >
                </div>

                <div>
                    <label for="option_b">Option B</label>
                    <input
                        type="text"
                        name="option_b"
                        id="option_b"
                        placeholder="Enter option B"
                        required
                    >
                </div>

                <div>
                    <label for="option_c">Option C</label>
                    <input
                        type="text"
                        name="option_c"
                        id="option_c"
                        placeholder="Enter option C"
                        required
                    >
                </div>

                <div>
                    <label for="option_d">Option D</label>
                    <input
                        type="text"
                        name="option_d"
                        id="option_d"
                        placeholder="Enter option D"
                        required
                    >
                </div>
            </div>

            <label for="correct_answer">Correct Answer</label>
            <select name="correct_answer" id="correct_answer" required>
                <option value="">Choose the correct option</option>
                <option value="A">Option A</option>
                <option value="B">Option B</option>
                <option value="C">Option C</option>
                <option value="D">Option D</option>
            </select>

            <button
                class="add-btn"
                type="submit"
                name="add_question"
            >
                ✨ Add Question
            </button>
        </form>

        <?php endif; ?>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <h2>📋 Existing Questions</h2>
            <p class="small">
                Review the saved questions and their correct answers.
                Deleting a question is permanent.
            </p>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Question & Options</th>
                        <th>Answer</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($questions->num_rows === 0): ?>
                    <tr>
                        <td colspan="5" class="empty">
                            No questions found. Add your first question above!
                        </td>
                    </tr>
                <?php else: ?>
                    <?php while ($q = $questions->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <span class="id-badge">
                                    #<?= (int)$q["question_id"] ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $q["category_name"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>
                            </td>

                            <td>
                                <strong class="question-text">
                                    <?= htmlspecialchars(
                                        $q["question"],
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>
                                </strong>

                                <span class="option-line">
                                    A. <?= htmlspecialchars(
                                        $q["option_a"],
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>
                                </span>

                                <span class="option-line">
                                    B. <?= htmlspecialchars(
                                        $q["option_b"],
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>
                                </span>

                                <span class="option-line">
                                    C. <?= htmlspecialchars(
                                        $q["option_c"],
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>
                                </span>

                                <span class="option-line">
                                    D. <?= htmlspecialchars(
                                        $q["option_d"],
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>
                                </span>
                            </td>

                            <td>
                                <span class="answer-badge">
                                    <?= htmlspecialchars(
                                        $q["correct_answer"],
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>
                                </span>
                            </td>

                            <td>
                                <form
                                    method="POST"
                                    action="admin_questions.php"
                                    onsubmit="return confirm('Delete this question permanently?');"
                                >
                                    <input
                                        type="hidden"
                                        name="question_id"
                                        value="<?= (int)$q["question_id"] ?>"
                                    >

                                    <button
                                        class="delete-btn"
                                        type="submit"
                                        name="delete_question"
                                    >
                                        🗑 Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<footer>
    QuizMaster © <?= date("Y") ?> · Admin Question Management
</footer>

</body>
</html>