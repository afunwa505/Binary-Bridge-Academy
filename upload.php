
<?php

session_start();

require_once "config.php";


// ======================================
// REDIRECT HELPER
// ======================================

function uploadRedirect($message, $type = "error") {

    $_SESSION["gallery_message"] = $message;

    $_SESSION["gallery_message_type"] = $type;

    header("Location: gallery.php#upload-section");

    exit;

}


// ======================================
// CHECK REQUEST METHOD
// ======================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: gallery.php");

    exit;

}


// ======================================
// VALIDATE CSRF TOKEN
// ======================================

$submittedToken = $_POST["gallery_token"] ?? "";

$sessionToken = $_SESSION["gallery_token"] ?? "";

if (
    !is_string($submittedToken) ||
    !is_string($sessionToken) ||
    $sessionToken === "" ||
    !hash_equals($sessionToken, $submittedToken)
) {

    uploadRedirect("Invalid form submission. Refresh the page and try again.");

}


// ======================================
// VALIDATE CONSENT
// ======================================

if (empty($_POST["consent"])) {

    uploadRedirect("Please confirm that you have permission to upload this media.");

}


// ======================================
// COLLECT FORM INFORMATION
// ======================================

$studentSchool = trim($_POST["student_school"] ?? "");

$technology = trim($_POST["technology"] ?? "");

$location = trim($_POST["location"] ?? "");

$description = trim($_POST["description"] ?? "");


if (
    $studentSchool === "" ||
    $technology === "" ||
    $location === ""
) {

    uploadRedirect("Please complete all required fields.");

}


if (
    strlen($studentSchool) > 150 ||
    strlen($location) > 150 ||
    strlen($description) > 1000
) {

    uploadRedirect("One or more fields exceed the allowed length.");

}


// ======================================
// VALIDATE UPLOADED FILE
// ======================================

if (!isset($_FILES["media"])) {

    uploadRedirect("No file was selected.");

}

$file = $_FILES["media"];


if ($file["error"] !== UPLOAD_ERR_OK) {

    $uploadErrors = [

        UPLOAD_ERR_INI_SIZE => "The file exceeds the server upload limit.",

        UPLOAD_ERR_FORM_SIZE => "The file exceeds the form upload limit.",

        UPLOAD_ERR_PARTIAL => "The file was only partially uploaded.",

        UPLOAD_ERR_NO_FILE => "Please select a file.",

        UPLOAD_ERR_NO_TMP_DIR => "The server temporary upload folder is missing.",

        UPLOAD_ERR_CANT_WRITE => "The server could not write the uploaded file.",

        UPLOAD_ERR_EXTENSION => "A server extension stopped the upload."

    ];

    uploadRedirect(
        $uploadErrors[$file["error"]] ?? "An unknown upload error occurred."
    );

}


// ======================================
// CHECK FILE SIZE
// ======================================

$maxSize = 50 * 1024 * 1024;

if ($file["size"] <= 0 || $file["size"] > $maxSize) {

    uploadRedirect("File size must be greater than zero and not exceed 50MB.");

}


// ======================================
// ALLOWED FILE TYPES
// ======================================

$allowedTypes = [

    "jpg" => ["image/jpeg"],

    "jpeg" => ["image/jpeg"],

    "png" => ["image/png"],

    "webp" => ["image/webp"],

    "mp3" => ["audio/mpeg"],

    "m4a" => ["audio/mp4", "audio/x-m4a"],

    "wav" => ["audio/wav", "audio/x-wav"],

    "ogg" => ["audio/ogg", "application/ogg"],

    "mp4" => ["video/mp4"],

    "webm" => ["video/webm"],

    "mov" => ["video/quicktime"]

];


$originalName = basename($file["name"]);

$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));


if (!isset($allowedTypes[$extension])) {

    uploadRedirect("Unsupported file format. Please select an allowed image, audio or video file.");

}


// ======================================
// DETECT ACTUAL MIME TYPE
// ======================================

if (!class_exists("finfo")) {

    uploadRedirect("The server does not support file type validation.");

}

$finfo = new finfo(FILEINFO_MIME_TYPE);

$mimeType = $finfo->file($file["tmp_name"]);


if (
    !$mimeType ||
    !in_array($mimeType, $allowedTypes[$extension], true)
) {

    uploadRedirect("The file content does not match its extension. Please try another file.");

}


// ======================================
// DETERMINE MEDIA CATEGORY
// ======================================

if (str_starts_with($mimeType, "image/")) {

    $fileType = "image";

} elseif (str_starts_with($mimeType, "audio/")) {

    $fileType = "audio";

} elseif (str_starts_with($mimeType, "video/")) {

    $fileType = "video";

} else {

    uploadRedirect("Unsupported media category.");

}


// ======================================
// CREATE UPLOAD DIRECTORY
// ======================================

$uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . "uploads";


if (!is_dir($uploadDirectory)) {

    if (!mkdir($uploadDirectory, 0755, true)) {

        uploadRedirect("Unable to create the uploads folder.");

    }

}


if (!is_writable($uploadDirectory)) {

    uploadRedirect("The uploads folder is not writable by PHP.");

}


// ======================================
// GENERATE UNIQUE FILE NAME
// ======================================

$storedName = bin2hex(random_bytes(18)) . "." . $extension;

$destination = $uploadDirectory . DIRECTORY_SEPARATOR . $storedName;


// ======================================
// MOVE FILE TO UPLOADS FOLDER
// ======================================

if (!move_uploaded_file($file["tmp_name"], $destination)) {

    uploadRedirect("The file could not be saved. Check your uploads folder permissions.");

}


// ======================================
// SAVE FILE INFORMATION TO DATABASE
// ======================================

try {

    $sql = "INSERT INTO videos
    (
        student_school,
        technology,
        location,
        description,
        original_name,
        stored_name,
        file_type,
        file_size,
        status
    )
    VALUES
    (
        :student_school,
        :technology,
        :location,
        :description,
        :original_name,
        :stored_name,
        :file_type,
        :file_size,
        1
    )";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([

        ":student_school" => $studentSchool,

        ":technology" => $technology,

        ":location" => $location,

        ":description" => $description,

        ":original_name" => $originalName,

        ":stored_name" => $storedName,

        ":file_type" => $fileType,

        ":file_size" => $file["size"]

    ]);


    // Confirm database insertion

    if ($stmt->rowCount() !== 1) {

        throw new RuntimeException("Database insertion was not confirmed.");

    }


    uploadRedirect(
        "Your file was uploaded successfully! It is now awaiting administrator approval.",
        "success"
    );


} catch (Throwable $e) {

    // Remove physical file if database insertion fails

    if (is_file($destination)) {

        unlink($destination);

    }


    // Log the technical error for troubleshooting

    error_log("Binary Bridge Academy upload error: " . $e->getMessage());


    uploadRedirect(
        "The upload could not be saved to the database. Please check the database structure and server error log."
    );

}
