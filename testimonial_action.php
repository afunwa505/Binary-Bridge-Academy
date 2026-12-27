
<?php

session_start();

require_once "config.php";


// Verify administrator login

if (empty($_SESSION["admin_id"])) {

    header("Location: admin_login.php");

    exit;

}


// Accept POST requests only

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: admin_testimonials.php");

    exit;

}


// Verify security token

$token = $_POST["csrf_token"] ?? "";

if (
    empty($_SESSION["admin_csrf"]) ||
    !hash_equals($_SESSION["admin_csrf"], $token)
) {

    die("Invalid security token. Please refresh the page.");

}


// Validate ID and action

$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

$action = $_POST["action"] ?? "";


if (
    !$id ||
    !in_array($action, ["approve", "delete"], true)
) {

    die("Invalid request.");

}


// Confirm testimonial exists

$stmt = $pdo->prepare(

    "SELECT id FROM testimonials WHERE id = ?"

);

$stmt->execute([$id]);

$review = $stmt->fetch();


if (!$review) {

    die("Testimonial not found.");

}


// APPROVE TESTIMONIAL

if ($action === "approve") {

    $stmt = $pdo->prepare(

        "UPDATE testimonials

         SET status = 1

         WHERE id = ?"

    );

    $stmt->execute([$id]);


    $_SESSION["admin_testimonial_message"] =

        "Testimonial approved successfully! It is now visible on the public website.";

}


// DELETE TESTIMONIAL

if ($action === "delete") {

    $stmt = $pdo->prepare(

        "DELETE FROM testimonials WHERE id = ?"

    );

    $stmt->execute([$id]);


    $_SESSION["admin_testimonial_message"] =

        "Testimonial deleted successfully.";

}


// Return to testimonial dashboard

header("Location: admin_testimonials.php");

exit;

?>
