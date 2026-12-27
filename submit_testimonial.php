
<?php

session_start();

require_once "config.php";


function testimonialRedirect($type, $message) {

    $_SESSION["testimonial_message_type"] = $type;

    $_SESSION["testimonial_message"] = $message;

    header("Location: testimonials.php#submit-review");

    exit;

}


// Accept POST requests only

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: testimonials.php");

    exit;

}


// Verify CSRF token

$token = $_POST["testimonial_token"] ?? "";

if (
    empty($_SESSION["testimonial_token"]) ||
    !hash_equals($_SESSION["testimonial_token"], $token)
) {

    testimonialRedirect("error", "Invalid session. Please try again.");

}


// Basic spam protection

if (!empty($_POST["website"])) {

    testimonialRedirect("success", "Thank you for your feedback.");

}


// Collect form information

$name = trim($_POST["client_name"] ?? "");

$organization = trim($_POST["organization"] ?? "");

$technology = trim($_POST["technology"] ?? "");

$location = trim($_POST["location"] ?? "");

$rating = filter_var(
    $_POST["rating"] ?? "",
    FILTER_VALIDATE_INT
);

$feedback = trim($_POST["feedback"] ?? "");

$consent = $_POST["consent"] ?? "";


// Validate required information

if (
    $name === "" ||
    $technology === "" ||
    $feedback === ""
) {

    testimonialRedirect("error", "Please complete all required fields.");

}


// Validate field lengths

if (
    mb_strlen($name) > 150 ||
    mb_strlen($organization) > 150 ||
    mb_strlen($technology) > 100 ||
    mb_strlen($location) > 150 ||
    mb_strlen($feedback) < 10 ||
    mb_strlen($feedback) > 2000
) {

    testimonialRedirect("error", "Please check the length of your information.");

}


// Validate rating

if ($rating === false || $rating < 1 || $rating > 5) {

    testimonialRedirect("error", "Please select a valid star rating.");

}


// Validate consent

if ($consent !== "1") {

    testimonialRedirect("error", "Please give permission before submitting.");

}


// Allowed technologies

$allowedTechnologies = [

    "Scratch 3",
    "HTML and CSS",
    "JavaScript",
    "Python",
    "Artificial Intelligence",
    "Web Development",
    "Robotics",
    "Other"

];

if (!in_array($technology, $allowedTechnologies, true)) {

    testimonialRedirect("error", "Invalid course selection.");

}


// Save testimonial

try {

    $stmt = $pdo->prepare(

        "INSERT INTO testimonials

        (
            client_name,
            organization,
            technology,
            location,
            rating,
            feedback
        )

        VALUES (?, ?, ?, ?, ?, ?)"

    );


    $stmt->execute([

        $name,

        $organization,

        $technology,

        $location,

        $rating,

        $feedback

    ]);


    // Refresh security token

    $_SESSION["testimonial_token"] = bin2hex(random_bytes(32));


    testimonialRedirect(

        "success",

        "Thank you for sharing your experience! Your testimonial has been submitted and is awaiting approval."

    );


} catch (PDOException $e) {

    testimonialRedirect(

        "error",

        "Sorry, we could not submit your feedback. Please try again."

    );

}

?>
