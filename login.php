<?php
session_start();
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT user_id, name, password FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user["password"])) {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["name"] = $user["name"];

            $stmt->close();

            header("Location: dashboard.php");
            exit;
        }
    }

    $message = "Invalid email or password.";
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Login | QuizMaster</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px 16px;
            color: #f1f5f9;
            background:
                radial-gradient(circle at top left, #123b68 0, transparent 40%),
                radial-gradient(circle at bottom right, #102d55 0, transparent 35%),
                #050b18;
        }

        .login-box {
            width: 100%;
            max-width: 450px;
            padding: 36px 30px;
            background: rgba(12, 23, 43, 0.96);
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 20px;
            box-shadow: 0 0 35px rgba(0, 153, 255, 0.12);
        }

        .logo {
            text-align: center;
            font-size: 36px;
            margin-bottom: 12px;
        }

        h2 {
            text-align: center;
            color: #67d7ff;
            font-size: 26px;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #a6b7ce;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            color: #e2eaf6;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            background: #081426;
            color: #ffffff;
            border: 1px solid #2a405d;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input::placeholder {
            color: #71839c;
        }

        input:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.12);
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(90deg, #0284c7, #2563eb);
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 22px rgba(56, 189, 248, 0.3);
        }

        .message {
            color: #fca5a5;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.35);
            border-radius: 8px;
            padding: 12px;
            margin: 18px 0 10px;
            text-align: center;
            font-size: 14px;
            line-height: 1.5;
        }

        .links {
            text-align: center;
            margin-top: 23px;
            color: #a6b7ce;
            font-size: 14px;
            line-height: 2.2;
        }

        a {
            color: #67d7ff;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            color: #71839c;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 400px) {
            .login-box {
                padding: 28px 20px;
            }

            h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>
    <div class="login-box">

        <div class="logo">🎓</div>

        <h2>Welcome Back!</h2>

        <p class="subtitle">
            Log in to QuizMaster and continue your learning journey.
        </p>

        <?php if ($message !== ""): ?>
            <p class="message">
                <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your registered email"
                autocomplete="email"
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

            <button type="submit">Login to QuizMaster →</button>

        </form>

        <div class="links">
            <a href="forgot_password.php">Forgot Password?</a>

            <br>

            Don't have an account?
            <a href="register.php">Register here</a>

            <br>

            <a href="index.php">← Back to Home</a>
        </div>

        <div class="footer">
            Learn • Practice • Succeed 💙
        </div>

    </div>
</body>
</html>