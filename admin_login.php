
<?php

session_start();

require_once "config.php";


// Redirect if already logged in

if (!empty($_SESSION["admin_id"])) {

    header("Location: admin_dashboard.php");

    exit;

}


// Generate login CSRF token

if (empty($_SESSION["login_csrf"])) {

    $_SESSION["login_csrf"] = bin2hex(random_bytes(32));

}


// Login message

$error = "";


// Process login

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $token = $_POST["csrf_token"] ?? "";


    if (
        empty($_SESSION["login_csrf"]) ||
        !hash_equals($_SESSION["login_csrf"], $token)
    ) {

        $error = "Invalid session. Please refresh the page.";

    } else {


        $username = trim($_POST["username"] ?? "");

        $password = $_POST["password"] ?? "";


        if ($username === "" || $password === "") {

            $error = "Please enter your username and password.";

        } else {


            // Find administrator

            $stmt = $pdo->prepare(

                "SELECT id, username, password

                 FROM admins

                 WHERE username = ?

                 LIMIT 1"

            );

            $stmt->execute([$username]);

            $admin = $stmt->fetch();


            // Verify password

            if (
                $admin &&
                password_verify($password, $admin["password"])
            ) {


                // Prevent session fixation

                session_regenerate_id(true);


                // Create administrator session

                $_SESSION["admin_id"] = $admin["id"];

                $_SESSION["admin_username"] = $admin["username"];


                // Generate dashboard CSRF token

                $_SESSION["admin_csrf"] = bin2hex(random_bytes(32));


                unset($_SESSION["login_csrf"]);


                header("Location: admin_dashboard.php");

                exit;


            } else {

                $error = "Incorrect username or password.";

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Binary Bridge Academy</title>

    <link rel="stylesheet" href="style.css">

</head>


<body class="admin-body">


<div class="admin-login-container">


   


    <h2>Welcome Back!</h2>

    <p>Sign in to manage Binary Bridge Academy.</p>



    <?php if ($error): ?>

        <div class="admin-message error">

            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>

        </div>

    <?php endif; ?>



    <form method="POST" action="">


        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["login_csrf"], ENT_QUOTES, "UTF-8") ?>"
        >


        <label>Username</label>

        <input
            type="text"
            name="username"
            placeholder="Enter your username"
            autocomplete="username"
            required
        >


        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            required
        >


        <button type="submit" class="admin-button">

            Login to Dashboard

        </button>


    </form>



    <a href="index.html" class="back-home">

        ← Back to Homepage

    </a>


</div>


</body>

</html>
