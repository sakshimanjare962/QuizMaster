<?php
session_start();
require_once "db.php";

if (isset($_SESSION["admin_id"])) {
    header("Location: admin_dashboard.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT admin_id, username, password
         FROM admins
         WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close();

    if ($admin && password_verify($password, $admin["password"])) {
        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["admin_id"];
        $_SESSION["admin_username"] = $admin["username"];

        header("Location: admin_dashboard.php");
        exit;
    }

    $message = "Invalid admin username or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | QuizMaster</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    min-height: 100vh;
    padding: 22px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;
    color: #edf5ff;
    background:
        radial-gradient(ellipse at top, #142b58 0%, transparent 55%),
        linear-gradient(135deg, #050b1b, #0a1530 55%, #061024);
}

.login-box {
    width: 100%;
    max-width: 430px;
    padding: 36px 30px;
    background: rgba(13, 27, 56, 0.97);
    border: 1px solid rgba(56, 189, 248, 0.4);
    border-radius: 20px;
    box-shadow:
        0 0 35px rgba(56, 189, 248, 0.12),
        0 20px 45px rgba(0, 0, 0, 0.3);
}

.logo {
    width: 76px;
    height: 76px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    background: rgba(56, 189, 248, 0.1);
    border: 1px solid rgba(56, 189, 248, 0.4);
    border-radius: 20px;
}

h2 {
    margin-bottom: 12px;
    color: #67e8f9;
    text-align: center;
    font-size: 27px;
}

.subtitle {
    margin-bottom: 27px;
    color: #a9bad7;
    text-align: center;
    line-height: 1.6;
    font-size: 14px;
}

label {
    display: block;
    margin: 18px 0 8px;
    color: #d8e8ff;
    font-size: 14px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px 14px;
    color: #f1f5ff;
    background: #09172e;
    border: 1px solid #315078;
    border-radius: 9px;
    font-size: 15px;
    outline: none;
    transition: 0.2s;
}

input::placeholder {
    color: #7185a8;
}

input:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.12);
}

button {
    width: 100%;
    margin-top: 25px;
    padding: 14px;
    color: #061024;
    background: linear-gradient(135deg, #67e8f9, #38bdf8);
    border: none;
    border-radius: 9px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

button:hover {
    transform: translateY(-2px);
    background: #a5f3fc;
    box-shadow: 0 0 20px rgba(56, 189, 248, 0.22);
}

.message {
    margin-bottom: 18px;
    padding: 12px;
    color: #fecaca;
    background: rgba(220, 38, 38, 0.1);
    border: 1px solid rgba(248, 113, 113, 0.3);
    border-radius: 8px;
    text-align: center;
    font-size: 14px;
    line-height: 1.5;
}

.links {
    margin-top: 24px;
    text-align: center;
}

.links a {
    color: #7dd3fc;
    text-decoration: none;
    font-size: 14px;
}

.links a:hover {
    color: #a5f3fc;
    text-decoration: underline;
}

.security {
    margin-top: 25px;
    padding-top: 18px;
    color: #7185a8;
    border-top: 1px solid #243653;
    text-align: center;
    font-size: 12px;
}

@media (max-width: 480px) {
    .login-box {
        padding: 30px 22px;
    }

    h2 {
        font-size: 24px;
    }
}
</style>
</head>

<body>

<main class="login-box">

    <div class="logo">🛠️</div>

    <h2>Admin Login</h2>

    <p class="subtitle">
        Welcome back! Sign in to manage your QuizMaster platform.
    </p>

    <?php if ($message !== ""): ?>
        <p class="message" role="alert">
            <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="admin_login.php">
        <label for="username">Admin Username</label>

        <input
            type="text"
            id="username"
            name="username"
            placeholder="Enter admin username"
            autocomplete="username"
            required
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            required
        >

        <button type="submit">🔐 Sign In to Admin Panel</button>
    </form>

    <div class="links">
        <a href="index.php">← Back to Home</a>
    </div>

    <div class="security">
        🔒 Authorised administrators only
        <br><br>
        QuizMaster · Admin Portal
    </div>

</main>

</body>
</html>