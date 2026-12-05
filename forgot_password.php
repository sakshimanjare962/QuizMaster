<?php
session_start();
require_once "db.php";

$message = "";
$email = "";
$resetLink = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ? LIMIT 1"
        );

        if (!$stmt) {
            die("Database query failed.");
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user) {
            // Generate a secure random token
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash("sha256", $token);
            $userId = (int)$user["user_id"];

            // Expire old reset requests for this user
            $stmt = $conn->prepare(
                "DELETE FROM password_resets WHERE user_id = ?"
            );
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();

            // Save the hashed token with a 15-minute expiry
            $stmt = $conn->prepare(
                "INSERT INTO password_resets
                 (user_id, token_hash, expires_at)
                 VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))"
            );

            $stmt->bind_param("is", $userId, $tokenHash);
            $stmt->execute();
            $stmt->close();

            // Local demonstration only; email is not configured
            $resetLink = "reset_password.php?token=" .
                         urlencode($token);

            $message = "Your account was found. Your local demo reset link is ready.";
        } else {
            $message =
                "No matching account was found. Please check your email address.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | QuizMaster</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            color: #eaf4ff;
            background: linear-gradient(135deg, #050b18, #0a2450, #07101f);
        }

        .card {
            width: 100%;
            max-width: 450px;
            padding: 30px;
            border-radius: 18px;
            background: #0d192b;
            border: 1px solid #1d4264;
            box-shadow: 0 12px 40px #00000040;
        }

        .logo {
            text-align: center;
            color: #35d9ff;
            font-size: 23px;
            font-weight: bold;
        }

        h1 {
            text-align: center;
            font-size: 25px;
        }

        .subtitle {
            text-align: center;
            color: #91a8c7;
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 20px 0 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            color: white;
            background: #091426;
            border: 1px solid #294461;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 18px;
            color: #06111f;
            background: #35d9ff;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .message {
            margin: 18px 0;
            padding: 12px;
            background: #142c40;
            border: 1px solid #23516a;
            border-radius: 8px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .reset-link, .back {
            display: block;
            margin-top: 18px;
            color: #35d9ff;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .back {
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="card">

    <div class="logo">⚡ QUIZMASTER</div>

    <h1>Forgot Password?</h1>

    <p class="subtitle">
        Enter the email address associated with your student account.
    </p>

    <?php if ($message !== "") { ?>
        <div class="message">
            <?php echo htmlspecialchars(
                $message, ENT_QUOTES, "UTF-8"
            ); ?>
        </div>
    <?php } ?>

    <form method="POST" action="forgot_password.php">

        <label for="email">Registered Email Address</label>

        <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars(
                $email, ENT_QUOTES, "UTF-8"
            ); ?>"
            placeholder="Enter your email"
            autocomplete="email"
            required
        >

        <button type="submit">Request Password Reset</button>

    </form>

    <?php if ($resetLink !== "") { ?>
        <a class="reset-link"
           href="<?php echo htmlspecialchars(
               $resetLink, ENT_QUOTES, "UTF-8"
           ); ?>">
            Open Password Reset Page
        </a>

        <p class="subtitle">
            This local demo link expires in 15 minutes.
        </p>
    <?php } ?>

    <a class="back" href="login.php">← Back to Login</a>

</div>
</body>
</html>