
<?php

session_start();

require_once "config.php";


// ======================================
// VERIFY ADMINISTRATOR
// ======================================

if (empty($_SESSION["admin_id"])) {

    header("Location: admin_login.php");

    exit;

}


// Accept POST requests only

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: admin_dashboard.php");

    exit;

}


// ======================================
// VERIFY CSRF TOKEN
// ======================================

$token = $_POST["csrf_token"] ?? "";

if (
    empty($_SESSION["admin_csrf"]) ||
    !hash_equals($_SESSION["admin_csrf"], $token)
) {

    die("Invalid security token. Please refresh the page.");

}


// ======================================
// VALIDATE REQUEST
// ======================================

$id = filter_var(

    $_POST["id"] ?? "",

    FILTER_VALIDATE_INT

);

$action = $_POST["action"] ?? "";


if (
    !$id ||
    !in_array($action, ["approve", "update", "delete"], true)
) {

    die("Invalid request.");

}


// ======================================
// FIND GALLERY ITEM
// ======================================

$stmt = $pdo->prepare(

    "SELECT * FROM gallery_items WHERE id = ?"

);

$stmt->execute([$id]);

$item = $stmt->fetch();


if (!$item) {

    die("Gallery item not found.");

}


// ======================================
// APPROVE UPLOAD
// ======================================

if ($action === "approve") {


    $stmt = $pdo->prepare(

        "UPDATE gallery_items

         SET status = 1

         WHERE id = ?"

    );


    $stmt->execute([$id]);


    $_SESSION["gallery_admin_message"] =

        "Gallery upload approved successfully.";


    header("Location: admin_dashboard.php?filter=pending");

    exit;

}


// ======================================
// UPDATE UPLOAD DETAILS
// ======================================

if ($action === "update") {


    $name = trim($_POST["student_school"] ?? "");

    $technology = trim($_POST["technology"] ?? "");

    $location = trim($_POST["location"] ?? "");

    $description = trim($_POST["description"] ?? "");


    if (
        $name === "" ||
        $technology === "" ||
        $location === ""
    ) {

        die("Please complete all required fields.");

    }


    if (
        mb_strlen($name) > 150 ||
        mb_strlen($technology) > 100 ||
        mb_strlen($location) > 150 ||
        mb_strlen($description) > 1000
    ) {

        die("One or more fields are too long.");

    }


    $stmt = $pdo->prepare(

        "UPDATE gallery_items

         SET student_school = ?,

             technology = ?,

             location = ?,

             description = ?

         WHERE id = ?"

    );


    $stmt->execute([

        $name,

        $technology,

        $location,

        $description,

        $id

    ]);


    $_SESSION["gallery_admin_message"] =

        "Gallery information updated successfully.";


    header("Location: admin_dashboard.php?filter=all");

    exit;

}


// ======================================
// DELETE GALLERY UPLOAD
// ======================================

if ($action === "delete") {


    $filename = $item["stored_name"];


    // Validate generated filename

    if (!preg_match('/^[a-f0-9]{36}\.(jpg|png|webp|mp3|m4a|wav|ogg|mp4|webm|mov)$/i', $filename)) {

        die("Invalid stored filename.");

    }


    $filePath = __DIR__ . "/uploads/" . $filename;


    // Delete database record first

    $stmt = $pdo->prepare(

        "DELETE FROM gallery_items WHERE id = ?"

    );

    $stmt->execute([$id]);


    // Delete physical file

    if (is_file($filePath)) {

        unlink($filePath);

    }


    $_SESSION["gallery_admin_message"] =

        "Gallery upload deleted successfully.";


    header("Location: admin_dashboard.php?filter=all");

    exit;

}

?>
