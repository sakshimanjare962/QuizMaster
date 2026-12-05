<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

function getCount($conn, $sql) {
    $result = $conn->query($sql);

    if (!$result) {
        return 0;
    }

    return (int)$result->fetch_row()[0];
}

$totalUsers = getCount($conn, "SELECT COUNT(*) FROM users");
$totalQuestions = getCount($conn, "SELECT COUNT(*) FROM questions");
$totalCategories = getCount($conn, "SELECT COUNT(*) FROM categories");
$totalResults = getCount($conn, "SELECT COUNT(*) FROM results");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | QuizMaster</title>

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
    padding: 20px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    background: rgba(8, 19, 42, 0.96);
    border-bottom: 1px solid #243d65;
}

header h2 {
    color: #67e8f9;
    font-size: 24px;
}

.logout {
    padding: 11px 18px;
    color: #c9eaff;
    background: #132747;
    border: 1px solid #31527e;
    border-radius: 9px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.2s;
}

.logout:hover {
    color: #061024;
    background: #67e8f9;
    border-color: #67e8f9;
}

.container {
    max-width: 1150px;
    margin: 35px auto;
    padding: 0 22px;
}

.welcome {
    padding: 30px;
    margin-bottom: 28px;
    background: rgba(13, 27, 56, 0.96);
    border: 1px solid rgba(56, 189, 248, 0.35);
    border-radius: 18px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
}

.welcome .tag {
    display: inline-block;
    margin-bottom: 16px;
    padding: 7px 12px;
    color: #a5f3fc;
    background: rgba(6, 182, 212, 0.12);
    border: 1px solid rgba(34, 211, 238, 0.25);
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 0.5px;
}

.welcome h1 {
    margin-bottom: 12px;
    color: #67e8f9;
    font-size: 30px;
    overflow-wrap: anywhere;
}

.welcome p {
    color: #a9bad7;
    line-height: 1.7;
}

.section-title {
    margin: 32px 0 18px;
    color: #e6f3ff;
    font-size: 22px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
}

.card {
    min-width: 0;
    padding: 23px;
    background: rgba(13, 27, 56, 0.96);
    border: 1px solid #243d65;
    border-radius: 16px;
    transition: 0.25s;
}

.card:hover {
    transform: translateY(-4px);
    border-color: #38bdf8;
    box-shadow: 0 8px 25px rgba(56, 189, 248, 0.1);
}

.card .emoji {
    margin-bottom: 18px;
    font-size: 27px;
}

.card p {
    margin-bottom: 12px;
    color: #a9bad7;
    font-size: 14px;
}

.card h2 {
    color: #67e8f9;
    font-size: 34px;
}

.actions {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.action {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
    padding: 20px;
    color: #e6f3ff;
    background: rgba(13, 27, 56, 0.96);
    border: 1px solid #243d65;
    border-radius: 13px;
    text-decoration: none;
    font-weight: bold;
    line-height: 1.5;
    transition: 0.2s;
}

.action .action-icon {
    flex-shrink: 0;
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #142d50;
    border: 1px solid #31527e;
    border-radius: 11px;
    font-size: 21px;
}

.action:hover {
    transform: translateY(-3px);
    border-color: #38bdf8;
    background: #102343;
    color: #67e8f9;
}

.action .arrow {
    margin-left: auto;
    color: #67e8f9;
}

footer {
    padding: 25px 15px;
    color: #7185a8;
    text-align: center;
    font-size: 12px;
}

@media (max-width: 850px) {
    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .actions {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 520px) {
    header {
        padding: 18px 5%;
    }

    header h2 {
        font-size: 20px;
    }

    .container {
        margin: 24px auto;
        padding: 0 15px;
    }

    .welcome {
        padding: 22px;
    }

    .welcome h1 {
        font-size: 25px;
    }

    .stats {
        gap: 12px;
    }

    .card {
        padding: 17px;
    }

    .card h2 {
        font-size: 29px;
    }

    .card p {
        font-size: 13px;
    }

    .actions {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<header>
    <h2>🛠️ QuizMaster Admin</h2>
    <a class="logout" href="admin_logout.php">↪ Logout</a>
</header>

<main class="container">

    <section class="welcome">
        <div class="tag">⚡ ADMIN CONTROL CENTER</div>

        <h1>
            Welcome,
            <?= htmlspecialchars(
                $_SESSION["admin_username"] ?? "Admin",
                ENT_QUOTES,
                "UTF-8"
            ) ?>! 🎉
        </h1>

        <p>
            Manage your QuizMaster platform, organise learning
            categories, maintain questions, and monitor student progress.
        </p>
    </section>

    <h2 class="section-title">📊 Platform Overview</h2>

    <section class="stats">
        <div class="card">
            <div class="emoji">👩‍🎓</div>
            <p>Total Students</p>
            <h2><?= $totalUsers ?></h2>
        </div>

        <div class="card">
            <div class="emoji">❓</div>
            <p>Total Questions</p>
            <h2><?= $totalQuestions ?></h2>
        </div>

        <div class="card">
            <div class="emoji">📚</div>
            <p>Total Categories</p>
            <h2><?= $totalCategories ?></h2>
        </div>

        <div class="card">
            <div class="emoji">🏆</div>
            <p>Quiz Attempts</p>
            <h2><?= $totalResults ?></h2>
        </div>
    </section>

    <h2 class="section-title">⚙️ Manage QuizMaster</h2>

    <section class="actions">
        <a class="action" href="admin_questions.php">
            <span class="action-icon">❓</span>
            <span>Manage Questions</span>
            <span class="arrow">›</span>
        </a>

        <a class="action" href="admin_categories.php">
            <span class="action-icon">📚</span>
            <span>Manage Categories</span>
            <span class="arrow">›</span>
        </a>

        <a class="action" href="admin_users.php">
            <span class="action-icon">👩‍🎓</span>
            <span>View Students</span>
            <span class="arrow">›</span>
        </a>

        <a class="action" href="admin_results.php">
            <span class="action-icon">🏆</span>
            <span>View Quiz Results</span>
            <span class="arrow">›</span>
        </a>

        <a class="action" href="index.php">
            <span class="action-icon">🌐</span>
            <span>Visit Student Website</span>
            <span class="arrow">›</span>
        </a>
    </section>

</main>

<footer>
    QuizMaster © 2026 · Admin Panel · Learn, Practise, Achieve
</footer>

</body>
</html>