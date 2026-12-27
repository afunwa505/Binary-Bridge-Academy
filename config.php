
<?php

// ======================================
// BINARY BRIDGE ACADEMY
// DATABASE CONFIGURATION
// ======================================


// Database credentials

define("DB_HOST", "localhost");

define("DB_NAME", "academic");

define("DB_USER", "root");

define("DB_PASS", "");


// Connect to database using PDO

try {

    $pdo = new PDO(

        "mysql:host=" . DB_HOST .
        ";dbname=" . DB_NAME .
        ";charset=utf8mb4",

        DB_USER,

        DB_PASS,

        [

            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES => false

        ]

    );

} catch (PDOException $e) {

    // Log the actual error privately

    error_log($e->getMessage());

    die("Database connection failed. Please try again later.");

}

?>
