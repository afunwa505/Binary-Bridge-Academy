
<?php
require_once "config.php";

$message = "";
$messageType = "";

try {
    // Check if an administrator already exists
    $checkAdmin = $pdo->query("SELECT COUNT(*) FROM admins");
    $adminExists = (int) $checkAdmin->fetchColumn() > 0;

    if ($_SERVER["REQUEST_METHOD"] === "POST" && !$adminExists) {

        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $confirmPassword = $_POST["confirm_password"] ?? "";

        if ($username === "" || $email === "" || $password === "") {
            $message = "Please complete all required fields.";
            $messageType = "error";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Please enter a valid email address.";
            $messageType = "error";

        } elseif (strlen($username) < 4) {
            $message = "Username must contain at least 4 characters.";
            $messageType = "error";

        } elseif (strlen($password) < 8) {
            $message = "Password must contain at least 8 characters.";
            $messageType = "error";

        } elseif ($password !== $confirmPassword) {
            $message = "Passwords do not match.";
            $messageType = "error";

        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO admins (username, email, password)
                    VALUES (:username, :email, :password)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":username" => $username,
                ":email" => $email,
                ":password" => $passwordHash
            ]);

            $message = "Administrator account created successfully. You can now log in.";
            $messageType = "success";
            $adminExists = true;
        }
    }

} catch (PDOException $e) {
    if ($e->getCode() === "23000") {
        $message = "That username or email address is already registered.";
    } else {
        $message = "Something went wrong while creating the account.";
    }

    $messageType = "error";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin | Binary Bridge Academy</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #f3f6fa;
            font-family: Arial, sans-serif;
        }

        .create-admin-container {
            max-width: 450px;
            margin: 70px auto;
            padding: 35px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .create-admin-container h2 {
            text-align: center;
            color: #071d49;
            margin-bottom: 10px;
        }

        .create-admin-container p {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        .create-admin-container label {
            display: block;
            margin: 15px 0 7px;
            color: #071d49;
            font-weight: bold;
        }

        .create-admin-container input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .create-admin-container button {
            width: 100%;
            padding: 14px;
            margin-top: 22px;
            border: none;
            border-radius: 6px;
            background: #079fc1;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .create-admin-container button:hover {
            background: #071d49;
        }

        .admin-message {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }

        .admin-message.success {
            background: #dff5e5;
            color: #176b32;
        }

        .admin-message.error {
            background: #ffe5e5;
            color: #a00000;
        }

        .login-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #079fc1;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="create-admin-container">

    <h2>Binary Bridge Academy</h2>
    <p>Create your administrator account</p>

    <?php if ($message !== ""): ?>
        <div class="admin-message <?php echo htmlspecialchars($messageType); ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($adminExists): ?>

        <p>An administrator account already exists. Use the admin login page.</p>

        <a href="admin_login.php" class="login-link">Go to Admin Login</a>

    <?php else: ?>

        <form method="POST" action="">

            <label>Username</label>
            <input type="text" name="username" minlength="4"
                   autocomplete="username" required>

            <label>Email Address</label>
            <input type="email" name="email"
                   autocomplete="email" required>

            <label>Password</label>
            <input type="password" name="password" minlength="8"
                   autocomplete="new-password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" minlength="8"
                   autocomplete="new-password" required>

            <button type="submit">Create Admin Account</button>

        </form>

    <?php endif; ?>

</div>

</body>
</html>
