<?php
session_start();
require_once "db.php";

$message = "";
$token = trim($_GET["token"] ?? $_POST["token"] ?? "");
$validToken = false;
$resetRecord = null;

/*
Expected database table:
password_resets
- user_id
- token_hash
- expires_at
*/

if ($token !== "" && strlen($token) <= 128) {
    $tokenHash = hash("sha256", $token);

    $stmt = $conn->prepare(
        "SELECT user_id
         FROM password_resets
         WHERE token_hash = ? AND expires_at > NOW()
         LIMIT 1"
    );

    if ($stmt) {
        $stmt->bind_param("s", $tokenHash);
        $stmt->execute();
        $resetRecord = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }

    $validToken = (bool)$resetRecord;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!$validToken) {
        $message = "This reset link is invalid or has expired. Please request a new one.";
    } elseif (strlen($password) < 8) {
        $message = "Your new password must contain at least 8 characters.";
    } elseif ($password !== $confirmPassword) {
        $message = "The passwords do not match. Please try again.";
    } else {
        $userId = (int)$resetRecord["user_id"];
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $conn->begin_transaction();

        try {
            $update = $conn->prepare(
                "UPDATE users SET password = ? WHERE user_id = ?"
            );
            $update->bind_param("si", $passwordHash, $userId);
            $update->execute();

            if ($update->affected_rows < 0) {
                throw new Exception("Password update failed.");
            }

            $update->close();

            // Consume this reset token so it cannot be reused.
            $delete = $conn->prepare(
                "DELETE FROM password_resets WHERE user_id = ?"
            );
            $delete->bind_param("i", $userId);
            $delete->execute();
            $delete->close();

            $conn->commit();

            $message = "Your password has been reset successfully. You can now log in.";
            $validToken = false;
        } catch (Throwable $e) {
            $conn->rollback();
            $message = "Unable to reset your password right now. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | QuizMaster</title>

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
            background:
                radial-gradient(ellipse at top left, #102e59, transparent 50%),
                linear-gradient(135deg, #050b18, #0a1428, #07101f);
        }

        .card {
            width: 100%;
            max-width: 430px;
            padding: 32px;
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
            margin-bottom: 28px;
        }

        h1 {
            text-align: center;
            font-size: 25px;
            margin-bottom: 12px;
        }

        .subtitle {
            text-align: center;
            color: #91a8c7;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #c6d5e9;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 18px;
            color: white;
            background: #091426;
            border: 1px solid #294461;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #35d9ff;
            box-shadow: 0 0 0 3px #35d9ff18;
        }

        button {
            width: 100%;
            padding: 13px;
            color: #06111f;
            background: #35d9ff;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #8ceaff;
        }

        .message {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 8px;
            background: #142c40;
            border: 1px solid #23516a;
            color: #bceeff;
            font-size: 14px;
            line-height: 1.5;
        }

        .back {
            display: block;
            margin-top: 22px;
            text-align: center;
            color: #35d9ff;
            text-decoration: none;
            font-size: 14px;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
<div class="card">

    <div class="logo">⚡ QUIZMASTER</div>

    <h1>Reset Password</h1>

    <p class="subtitle">
        Choose a new password for your student account.
    </p>

    <?php if ($message !== "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
        </div>

        <?php if (!$validToken) { ?>
            <a class="back" href="login.php">← Back to Login</a>
        <?php } ?>
    <?php } ?>

    <?php if ($validToken) { ?>
        <form method="POST" action="reset_password.php">
            <input
                type="hidden"
                name="token"
                value="<?php echo htmlspecialchars($token, ENT_QUOTES, "UTF-8"); ?>"
            >

            <label for="password">New Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="8"
                autocomplete="new-password"
                required
            >

            <label for="confirm_password">Confirm New Password</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="8"
                autocomplete="new-password"
                required
            >

            <button type="submit">Update Password</button>
        </form>
    <?php } ?>

</div>
</body>
</html>