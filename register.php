<?php
session_start();
require_once "db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($password) < 6) {
        $message = "Enter a valid name and email. Password must be at least 6 characters.";
        $messageType = "error";
    } else {
        $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "This email is already registered. Please log in.";
            $messageType = "error";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $name, $email, $hashedPassword);

            if ($stmt->execute()) {
                $message = "Account created successfully! You can now log in.";
                $messageType = "success";
            } else {
                $message = "Registration failed. Please try again.";
                $messageType = "error";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration | QuizMaster</title>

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

        .form-box {
            width: 100%;
            max-width: 450px;
            padding: 36px 30px;
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 20px;
            background: rgba(12, 23, 43, 0.96);
            box-shadow: 0 0 35px rgba(0, 153, 255, 0.12);
        }

        .logo {
            text-align: center;
            font-size: 34px;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            color: #67d7ff;
            font-size: 25px;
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
            margin-top: 17px;
            margin-bottom: 8px;
            color: #e2eaf6;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #2a405d;
            border-radius: 9px;
            background: #081426;
            color: #ffffff;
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
            padding: 12px;
            margin: 18px 0 10px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .success {
            color: #86efac;
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.35);
        }

        .error {
            color: #fca5a5;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.35);
        }

        .links {
            text-align: center;
            margin-top: 23px;
            color: #a6b7ce;
            font-size: 14px;
            line-height: 2;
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

        .back-home {
            display: inline-block;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            color: #71839c;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 400px) {
            .form-box {
                padding: 28px 20px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <div class="form-box">

        <div class="logo">🎓</div>

        <h2>Join QuizMaster</h2>

        <p class="subtitle">
            Create your student account and start your learning journey.
        </p>

        <?php if ($message !== ""): ?>
            <p class="message <?= htmlspecialchars($messageType, ENT_QUOTES, "UTF-8") ?>">
                <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                placeholder="Enter your full name"
                autocomplete="name"
                required
            >

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="254"
                placeholder="Enter your email address"
                autocomplete="email"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="6"
                placeholder="At least 6 characters"
                autocomplete="new-password"
                required
            >

            <button type="submit">Create My Account →</button>

        </form>

        <div class="links">
            Already registered?
            <a href="login.php">Student Login</a>

            <br>

            <a href="index.php" class="back-home">← Back to Home</a>
        </div>

        <div class="footer">
            Learn • Practice • Succeed 💙
        </div>

    </div>
</body>
</html>