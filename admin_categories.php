<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";
$error = "";

// Add category
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["add_category"])) {

    $name = trim($_POST["category_name"] ?? "");

    if ($name === "") {
        $error = "Please enter a category name.";
    } elseif (mb_strlen($name) > 100) {
        $error = "Category name must not exceed 100 characters.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO categories (category_name) VALUES (?)"
        );
        $stmt->bind_param("s", $name);

        if ($stmt->execute()) {
            $message = "Category added successfully!";
        } else {
            $error = "Could not add category. It may already exist.";
        }

        $stmt->close();
    }
}

// Delete category
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["delete_category"])) {

    $category_id = filter_input(
        INPUT_POST,
        "category_id",
        FILTER_VALIDATE_INT
    );

    if ($category_id && $category_id > 0) {
        // Do not delete categories used by questions or results.
        $stmt = $conn->prepare(
            "SELECT
                (SELECT COUNT(*) FROM questions WHERE category_id = ?) +
                (SELECT COUNT(*) FROM results WHERE category_id = ?)"
        );
        $stmt->bind_param("ii", $category_id, $category_id);
        $stmt->execute();
        $stmt->bind_result($usedCount);
        $stmt->fetch();
        $stmt->close();

        if ($usedCount > 0) {
            $error = "This category has questions or quiz results. Remove or reassign them before deleting it.";
        } else {
            $stmt = $conn->prepare(
                "DELETE FROM categories WHERE category_id = ?"
            );
            $stmt->bind_param("i", $category_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $message = "Category deleted successfully!";
            } else {
                $error = "Category not found.";
            }

            $stmt->close();
        }
    } else {
        $error = "Invalid category ID.";
    }
}

// Get categories and question counts
$categories = $conn->query(
    "SELECT c.category_id, c.category_name,
            COUNT(q.question_id) AS question_count
     FROM categories c
     LEFT JOIN questions q ON c.category_id = q.category_id
     GROUP BY c.category_id, c.category_name
     ORDER BY c.category_id"
);

if (!$categories) {
    die("Unable to load categories. Please check the database.");
}

$totalCategories = $categories->num_rows;
$totalQuestions = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Categories | QuizMaster</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

:root {
    --bg: #070b18;
    --panel: #10182b;
    --panel-light: #151f36;
    --blue: #20cfff;
    --blue-dark: #0784e8;
    --text: #edf5ff;
    --muted: #98a9c6;
    --border: rgba(64, 163, 255, 0.19);
    --danger: #ff5d75;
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

/* Header */
header {
    padding: 22px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    background: rgba(9, 15, 32, 0.94);
    border-bottom: 1px solid var(--border);
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.2);
}

.brand {
    color: var(--blue);
    font-size: 22px;
    font-weight: 800;
    letter-spacing: 0.4px;
}

header a {
    color: var(--text);
    text-decoration: none;
    font-size: 14px;
    transition: 0.25s;
}

header a:hover,
.back:hover {
    color: var(--blue);
}

/* Main layout */
.container {
    max-width: 1100px;
    margin: 38px auto;
    padding: 0 22px 40px;
}

.page-heading {
    margin-bottom: 28px;
}

.page-heading h1 {
    font-size: clamp(25px, 4vw, 34px);
    margin-bottom: 10px;
}

.page-heading h1 span {
    color: var(--blue);
    text-shadow: 0 0 18px rgba(32, 207, 255, 0.25);
}

.page-heading p {
    color: var(--muted);
    line-height: 1.6;
}

.back {
    display: inline-block;
    color: var(--blue);
    text-decoration: none;
    margin-bottom: 24px;
    font-size: 14px;
}

/* Summary */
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

.stat-card .icon {
    font-size: 25px;
    margin-bottom: 12px;
}

.stat-card h2 {
    font-size: 28px;
    color: var(--blue);
    margin-bottom: 5px;
}

.stat-card p {
    color: var(--muted);
    font-size: 13px;
}

/* Panels */
.panel {
    background: rgba(16, 24, 43, 0.94);
    border: 1px solid var(--border);
    border-radius: 17px;
    padding: 28px;
    margin-bottom: 25px;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
}

.panel-heading {
    margin-bottom: 22px;
}

.panel-heading h2 {
    font-size: 21px;
    margin-bottom: 7px;
}

.panel-heading p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.6;
}

/* Form */
label {
    display: block;
    margin-bottom: 9px;
    font-size: 14px;
    font-weight: 600;
}

input[type="text"] {
    display: block;
    width: 100%;
    padding: 14px 15px;
    border-radius: 9px;
    border: 1px solid #2b3d5d;
    background: #080f20;
    color: var(--text);
    font-size: 15px;
    outline: none;
    transition: 0.25s;
}

input[type="text"]:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(32, 207, 255, 0.1);
}

input::placeholder {
    color: #71819d;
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
    margin-top: 17px;
    color: #04111f;
    background: linear-gradient(100deg, #20cfff, #3298ff);
    box-shadow: 0 0 18px rgba(32, 207, 255, 0.14);
}

.add-btn:hover {
    box-shadow: 0 0 23px rgba(32, 207, 255, 0.3);
}

.delete-btn {
    background: rgba(255, 93, 117, 0.1);
    color: #ff8194;
    border: 1px solid rgba(255, 93, 117, 0.3);
    padding: 9px 13px;
}

.delete-btn:hover {
    background: rgba(255, 93, 117, 0.2);
}

/* Feedback messages */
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

/* Table */
.table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 11px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 560px;
}

th,
td {
    padding: 16px;
    text-align: left;
    border-bottom: 1px solid rgba(64, 163, 255, 0.12);
    font-size: 14px;
}

th {
    background: #17243d;
    color: var(--blue);
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    white-space: nowrap;
}

td {
    color: #dce7fa;
}

tbody tr {
    background: rgba(8, 15, 32, 0.35);
    transition: background 0.2s;
}

tbody tr:hover {
    background: rgba(32, 207, 255, 0.045);
}

tbody tr:last-child td {
    border-bottom: none;
}

.category-name {
    font-weight: 600;
}

.count-badge {
    display: inline-block;
    min-width: 34px;
    text-align: center;
    padding: 6px 10px;
    border-radius: 20px;
    color: var(--blue);
    background: rgba(32, 207, 255, 0.09);
    border: 1px solid rgba(32, 207, 255, 0.17);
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
@media (max-width: 600px) {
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

    .stats {
        gap: 12px;
    }

    .stat-card {
        padding: 17px;
    }

    .stat-card h2 {
        font-size: 24px;
    }

    .panel {
        padding: 19px 15px;
    }

    .page-heading h1 {
        font-size: 26px;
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
        <h1>Manage <span>Categories</span> 📚</h1>
        <p>Create and organize quiz categories from one place.</p>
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
            <div class="icon">📂</div>
            <h2><?= (int)$totalCategories ?></h2>
            <p>Total Categories</p>
        </div>

        <div class="stat-card">
            <div class="icon">📝</div>
            <?php
            $questionTotal = $conn->query(
                "SELECT COUNT(*) AS total FROM questions"
            );
            $questionRow = $questionTotal
                ? $questionTotal->fetch_assoc()
                : ["total" => 0];
            ?>
            <h2><?= (int)$questionRow["total"] ?></h2>
            <p>Total Quiz Questions</p>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <h2>➕ Add New Category</h2>
            <p>Enter a name for the new quiz category.</p>
        </div>

        <form method="POST" action="admin_categories.php">
            <label for="category_name">Category Name</label>

            <input
                type="text"
                id="category_name"
                name="category_name"
                maxlength="100"
                placeholder="Example: Python Programming"
                autocomplete="off"
                required
            >

            <button class="add-btn" type="submit" name="add_category">
                ✨ Add Category
            </button>
        </form>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <h2>📋 Existing Categories</h2>
            <p>View category IDs and question counts. Categories with questions or saved results cannot be deleted.</p>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Questions</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($categories->num_rows === 0): ?>
                    <tr>
                        <td colspan="4" class="empty">
                            No categories found. Add your first category above!
                        </td>
                    </tr>
                <?php else: ?>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int)$cat["category_id"] ?></td>

                            <td class="category-name">
                                <?= htmlspecialchars(
                                    $cat["category_name"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>
                            </td>

                            <td>
                                <span class="count-badge">
                                    <?= (int)$cat["question_count"] ?>
                                </span>
                            </td>

                            <td>
                                <form
                                    method="POST"
                                    action="admin_categories.php"
                                    onsubmit="return confirm('Delete this category? This is allowed only when it has no questions or quiz results.');"
                                >
                                    <input
                                        type="hidden"
                                        name="category_id"
                                        value="<?= (int)$cat["category_id"] ?>"
                                    >

                                    <button
                                        class="delete-btn"
                                        type="submit"
                                        name="delete_category"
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
    QuizMaster © <?= date("Y") ?> · Admin Category Management
</footer>

</body>
</html>