
<?php

include 'config.php';

$statusMsg = '';

$targetDir = __DIR__ . "/uploads/";
$uploadPath = "uploads/";

// Create uploads folder if it doesn't exist
if (!is_dir($targetDir)) {
<?php

include 'config.php';

$statusMsg = '';

$targetDir = __DIR__ . "/uploads/";
$uploadPath = "uploads/";

// Create uploads folder if it doesn't exist
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

// ======================================
// HANDLE VIDEO UPLOAD
// ======================================

if (isset($_POST['submit'])) {

    $student_name = trim($_POST['student_name'] ?? '');
    $technology = trim($_POST['technology'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (
        empty($student_name) ||
        empty($technology) ||
        empty($location)
    ) {

        $statusMsg = "Please complete all required fields.";

    } elseif (
        !isset($_POST['consent']) ||
        $_POST['consent'] !== '1'
    ) {

        $statusMsg = "Please confirm that you have permission to upload.";

    } elseif (
        !isset($_FILES['media']) ||
        $_FILES['media']['error'] !== UPLOAD_ERR_OK
    ) {

        $statusMsg = "Please select a valid video file.";

    } else {

        $file = $_FILES['media'];

        // Maximum file size: 50MB
        $maxSize = 50 * 1024 * 1024;

        $allowedExtensions = ['mp4', 'webm', 'mov'];

        $allowedMimeTypes = [
            'video/mp4',
            'video/webm',
            'video/quicktime'
        ];

        if ($file['size'] > $maxSize) {

            $statusMsg = "Video must not exceed 50MB.";

        } elseif (!is_uploaded_file($file['tmp_name'])) {

            $statusMsg = "Invalid uploaded file.";

        } else {

            $extension = strtolower(
                pathinfo($file['name'], PATHINFO_EXTENSION)
            );

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            if (
                !in_array($extension, $allowedExtensions, true) ||
                !in_array($mimeType, $allowedMimeTypes, true)
            ) {

                $statusMsg = "Only MP4, WEBM and MOV files are allowed.";

            } else {

                // Generate unique filename
                $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

                $targetFilePath = $targetDir . $fileName;

                if (move_uploaded_file(
                    $file['tmp_name'],
                    $targetFilePath
                )) {

                    try {

                        // PDO INSERT
                        $sql = "INSERT INTO videos
                        (student_name, technology, location, description, file_name)
                        VALUES
                        (:student_name, :technology, :location, :description, :file_name)";

                        $stmt = $pdo->prepare($sql);

                        $stmt->execute([
                            ':student_name' => $student_name,
                            ':technology' => $technology,
                            ':location' => $location,
                            ':description' => $description,
                            ':file_name' => $fileName
                        ]);

                        // Redirect to homepage after successful upload
                            header("Location: index.html?upload=success");
                            exit();

                    } catch (PDOException $e) {

                        // Remove file if database insertion fails
                        if (file_exists($targetFilePath)) {
                            unlink($targetFilePath);
                        }

                        error_log($e->getMessage());

                        $statusMsg = "Unable to save video information. Please try again.";

                    }

                } else {

                    $statusMsg = "Unable to upload video. Check folder permissions.";

                }

            }

        }

    }

}

// ======================================
// FETCH ALL VIDEOS
// ======================================

try {

    $sql = "SELECT * FROM videos ORDER BY uploaded_at DESC";

    $stmt = $pdo->query($sql);

    $videos = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log($e->getMessage());

    $videos = [];

    $statusMsg = "Unable to retrieve videos from the database.";

}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Learn coding, web development, app development and digital skills with Binary Bridge Academy.">

    <meta name="theme-color" content="#071d49">

    <title>Binary Bridge Academy | Learn. Build. Innovate.</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <style>

        /* VIDEO GALLERY */

        .Dbvideos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 35px;
        }

        .video-card {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border: 1px solid #eeeeee;
        }

        .video-card video {
            width: 100%;
            display: block;
            background: #000;
            aspect-ratio: 16 / 9;
        }

        .video-details {
            padding: 18px;
        }

        .video-details h3 {
            color: #071d49;
            margin-bottom: 10px;
        }

        .video-details p {
            color: #555;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 8px;
        }

        .upload-success {
            background: #e7f8ed;
            color: #176b35;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .upload-error {
            background: #ffe9e9;
            color: #b42318;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media(max-width: 600px) {
            .Dbvideos {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

<!-- TOPBAR -->

<div class="topbar">

    <div class="container topbar-inner">

        <span>Build skills for the digital future.</span>

        <div>
            <a href="mailto:thebinarybridgeacademy@gmail.com">
                thebinarybridgeacademy@gmail.com
            </a>

            <span class="top-divider">|</span>

            <a href="#contact">Enrolment is open</a>
        </div>

    </div>

</div>


<!-- HEADER -->

<header class="header">

    <div class="container nav-wrap">

        <a class="brand" href="index.html">

            <img src="images/binary-bridge-logo.png"
                 alt="Binary Bridge Academy logo">

        </a>

        <input type="checkbox" id="menu-toggle"
               aria-label="Toggle navigation">

        <label class="menu-button" for="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </label>

        <nav class="nav">

            <a class="active" href="index.html">Home</a>

            <a class="nav-cta" href="#upload-section">
                Gallery <span>↗</span>
            </a>

        </nav>

    </div>

</header>


<!-- GALLERY HERO -->

<section class="gallery-hero">

    <div class="container">

        <span class="panel-kicker">
            OUR STUDENT COMMUNITY
        </span>

        <h1>
            Explore Our Students'
            <span>Learning Journey</span>
        </h1>

        <p>
            Discover the creativity, innovation and achievements
            of students learning coding and technology with
            Binary Bridge Academy.
        </p>

        <a href="#upload-section" class="gallery-hero-btn">
            Share Your Learning Experience →
        </a>

    </div>

</section>


<!-- GALLERY SECTION -->

<section class="gallery-section">

    <div class="container">

        <div class="gallery-heading">

            <span class="panel-kicker">
                STUDENT PROJECTS & ACTIVITIES
            </span>

            <h2>Our Learning Gallery</h2>

            <p>
                A collection of videos from our coding and
                technology training programmes.
            </p>

        </div>


        <!-- SUCCESS MESSAGE -->

        <?php if (isset($_GET['upload']) && $_GET['upload'] === 'success'): ?>

            <p class="upload-success">
                Your video has been uploaded successfully
                and is now available in our gallery!
            </p>

        <?php endif; ?>


        <!-- ERROR MESSAGE -->

        <?php if (!empty($statusMsg)): ?>

            <p class="upload-error">
                <?php echo htmlspecialchars($statusMsg); ?>
            </p>

        <?php endif; ?>


        <!-- DISPLAY VIDEOS -->

      
<div class="Dbvideos">

    <?php if (!empty($videos)): ?>

        <?php foreach ($videos as $row): ?>

            <?php

            $videoURL = $uploadPath . rawurlencode($row['file_name']);

            $extension = strtolower(
                pathinfo($row['file_name'], PATHINFO_EXTENSION)
            );

            $videoType = 'video/mp4';

            if ($extension === 'webm') {
                $videoType = 'video/webm';
            } elseif ($extension === 'mov') {
                $videoType = 'video/quicktime';
            }

            ?>

            <div class="video-card">

                <video controls preload="metadata" playsinline>

                    <source
                        src="<?php echo htmlspecialchars($videoURL); ?>"
                        type="<?php echo $videoType; ?>"
                    >

                    Your browser does not support video playback.

                </video>

                <div class="video-details">

                    <h3>
                        <?php echo htmlspecialchars($row['student_name']); ?>
                    </h3>

                    <p>
                        <strong>Technology:</strong>
                        <?php echo htmlspecialchars($row['technology']); ?>
                    </p>

                    <p>
                        <strong>Location:</strong>
                        <?php echo htmlspecialchars($row['location']); ?>
                    </p>

                    <p>
                        <?php echo nl2br(htmlspecialchars($row['description'] ?? '')); ?>
                    </p>

                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No videos uploaded yet. Be the first to share!</p>

    <?php endif; ?>

</div>


</section>


<!-- UPLOAD SECTION -->

<section class="gallery-upload-section" id="upload-section">

    <div class="container">

        <div class="gallery-upload-container">


            <!-- UPLOAD INTRODUCTION -->

            <div class="gallery-upload-intro">

                <span class="panel-kicker">
                    BE PART OF OUR STORY
                </span>

                <h2>Share Your Learning Experience</h2>

                <p>
                    Are you a student, parent or school working
                    with Binary Bridge Academy?

                    Upload your coding projects and learning
                    videos and let others see your achievements.
                </p>

                <div class="upload-benefit">
                    <span>✓</span>
                    Showcase your coding projects.
                </div>

                <div class="upload-benefit">
                    <span>✓</span>
                    Celebrate your learning achievements.
                </div>

                <div class="upload-benefit">
                    <span>✓</span>
                    Inspire other students to learn technology.
                </div>

            </div>


            <!-- UPLOAD FORM -->

            <div class="gallery-upload-form">

                <h3>Upload Your Video</h3>

                <p>
                    Complete the form below to submit your video.
                </p>

                <form
                    action="gallery.php"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    <div class="gallery-input-group">

                        <label>Student Name / School Name *</label>

                        <input
                            type="text"
                            name="student_name"
                            placeholder="Enter student or school name"
                            maxlength="150"
                            required
                        >

                    </div>


                    <div class="gallery-input-group">

                        <label>Technology Being Learned *</label>

                        <select name="technology" required>

                            <option value="">Select technology</option>

                            <option value="Scratch 3">Scratch 3</option>

                            <option value="HTML and CSS">HTML and CSS</option>

                            <option value="JavaScript">JavaScript</option>

                            <option value="Python">Python</option>

                            <option value="Artificial Intelligence">
                                Artificial Intelligence
                            </option>

                            <option value="Web Development">
                                Web Development
                            </option>

                            <option value="Robotics">Robotics</option>

                            <option value="Other">Other</option>

                        </select>

                    </div>


                    <div class="gallery-input-group">

                        <label>Location *</label>

                        <input
                            type="text"
                            name="location"
                            placeholder="e.g. Lagos, Nigeria"
                            maxlength="150"
                            required
                        >

                    </div>


                    <div class="gallery-input-group">

                        <label>Description</label>

                        <textarea
                            name="description"
                            rows="4"
                            maxlength="1000"
                            placeholder="Describe the project or learning activity..."
                        ></textarea>

                    </div>


                    <div class="gallery-input-group">

                        <label>Upload Video *</label>

                        <input
                            type="file"
                            name="media"
                            accept="video/mp4,video/webm,video/quicktime"
                            required
                        >

                        <small>
                            Maximum file size: 50MB.
                            Supported formats: MP4, WEBM and MOV.
                        </small>

                    </div>


                    <div class="gallery-consent">

                        <input
                            type="checkbox"
                            name="consent"
                            value="1"
                            required
                        >

                        <label>
                            I confirm that I have permission to
                            submit this video and authorise
                            Binary Bridge Academy to display it
                            publicly on the website.
                        </label>

                    </div>


                    <button
                        type="submit"
                        class="gallery-submit-btn"
                        name="submit"
                    >
                        Upload Video →
                    </button>


                    <small class="gallery-upload-note">
                        Your video will appear in the gallery
                        immediately after a successful upload.
                    </small>

                </form>

            </div>

        </div>

    </div>

</section>


<!-- FOOTER -->

<footer class="footer">

    <div class="container">

        <p>
            © <?php echo date("Y"); ?>
            Binary Bridge Academy.
            Learn, Build, and Innovate.
        </p>

    </div>

</footer>

</body>
</html>

    mkdir($targetDir, 0755, true);
}

// ======================================
// HANDLE VIDEO UPLOAD
// ======================================

if (isset($_POST['submit'])) {

    $student_name = trim($_POST['student_name'] ?? '');
    $technology = trim($_POST['technology'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (
        empty($student_name) ||
        empty($technology) ||
        empty($location)
    ) {

        $statusMsg = "Please complete all required fields.";

    } elseif (
        !isset($_POST['consent']) ||
        $_POST['consent'] !== '1'
    ) {

        $statusMsg = "Please confirm that you have permission to upload.";

    } elseif (
        !isset($_FILES['media']) ||
        $_FILES['media']['error'] !== UPLOAD_ERR_OK
    ) {

        $statusMsg = "Please select a valid video file.";

    } else {

        $file = $_FILES['media'];

        // Maximum file size: 50MB
        $maxSize = 50 * 1024 * 1024;

        $allowedExtensions = ['mp4', 'webm', 'mov'];

        $allowedMimeTypes = [
            'video/mp4',
            'video/webm',
            'video/quicktime'
        ];

        if ($file['size'] > $maxSize) {

            $statusMsg = "Video must not exceed 50MB.";

        } elseif (!is_uploaded_file($file['tmp_name'])) {

            $statusMsg = "Invalid uploaded file.";

        } else {

            $extension = strtolower(
                pathinfo($file['name'], PATHINFO_EXTENSION)
            );

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            if (
                !in_array($extension, $allowedExtensions, true) ||
                !in_array($mimeType, $allowedMimeTypes, true)
            ) {

                $statusMsg = "Only MP4, WEBM and MOV files are allowed.";

            } else {

                // Generate unique filename
                $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

                $targetFilePath = $targetDir . $fileName;

                if (move_uploaded_file(
                    $file['tmp_name'],
                    $targetFilePath
                )) {

                    try {

                        // PDO INSERT
                        $sql = "INSERT INTO videos
                        (student_name, technology, location, description, file_name)
                        VALUES
                        (:student_name, :technology, :location, :description, :file_name)";

                        $stmt = $pdo->prepare($sql);

                        $stmt->execute([
                            ':student_name' => $student_name,
                            ':technology' => $technology,
                            ':location' => $location,
                            ':description' => $description,
                            ':file_name' => $fileName
                        ]);

                        // Redirect after successful upload
                        header("Location: gallery.php?upload=success");
                        exit();

                    } catch (PDOException $e) {

                        // Remove file if database insertion fails
                        if (file_exists($targetFilePath)) {
                            unlink($targetFilePath);
                        }

                        error_log($e->getMessage());

                        $statusMsg = "Unable to save video information. Please try again.";

                    }

                } else {

                    $statusMsg = "Unable to upload video. Check folder permissions.";

                }

            }

        }

    }

}

// ======================================
// FETCH ALL VIDEOS
// ======================================

try {

    $sql = "SELECT * FROM videos ORDER BY uploaded_at DESC";

    $stmt = $pdo->query($sql);

    $videos = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log($e->getMessage());

    $videos = [];

    $statusMsg = "Unable to retrieve videos from the database.";

}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Learn coding, web development, app development and digital skills with Binary Bridge Academy.">

    <meta name="theme-color" content="#071d49">

    <title>Binary Bridge Academy | Learn. Build. Innovate.</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <style>

        /* VIDEO GALLERY */

        .Dbvideos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 35px;
        }

        .video-card {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border: 1px solid #eeeeee;
        }

        .video-card video {
            width: 100%;
            display: block;
            background: #000;
            aspect-ratio: 16 / 9;
        }

        .video-details {
            padding: 18px;
        }

        .video-details h3 {
            color: #071d49;
            margin-bottom: 10px;
        }

        .video-details p {
            color: #555;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 8px;
        }

        .upload-success {
            background: #e7f8ed;
            color: #176b35;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .upload-error {
            background: #ffe9e9;
            color: #b42318;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media(max-width: 600px) {
            .Dbvideos {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

<!-- TOPBAR -->

<div class="topbar">

    <div class="container topbar-inner">

        <span>Build skills for the digital future.</span>

        <div>
            <a href="mailto:hello@binarybridgeacademy.com">
                hello@binarybridgeacademy.com
            </a>

            <span class="top-divider">|</span>

            <a href="#contact">Enrolment is open</a>
        </div>

    </div>

</div>


<!-- HEADER -->

<header class="header">

    <div class="container nav-wrap">

        <a class="brand" href="index.html">

            <img src="images/binary-bridge-logo.png"
                 alt="Binary Bridge Academy logo">

        </a>

        <input type="checkbox" id="menu-toggle"
               aria-label="Toggle navigation">

        <label class="menu-button" for="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </label>

        <nav class="nav">

            <a class="active" href="index.html">Home</a>

            <a class="nav-cta" href="#upload-section">
                Gallery <span>↗</span>
            </a>

        </nav>

    </div>

</header>


<!-- GALLERY HERO -->

<section class="gallery-hero">

    <div class="container">

        <span class="panel-kicker">
            OUR STUDENT COMMUNITY
        </span>

        <h1>
            Explore Our Students'
            <span>Learning Journey</span>
        </h1>

        <p>
            Discover the creativity, innovation and achievements
            of students learning coding and technology with
            Binary Bridge Academy.
        </p>

        <a href="#upload-section" class="gallery-hero-btn">
            Share Your Learning Experience →
        </a>

    </div>

</section>


<!-- GALLERY SECTION -->

<section class="gallery-section">

    <div class="container">

        <div class="gallery-heading">

            <span class="panel-kicker">
                STUDENT PROJECTS & ACTIVITIES
            </span>

            <h2>Our Learning Gallery</h2>

            <p>
                A collection of videos from our coding and
                technology training programmes.
            </p>

        </div>


        <!-- SUCCESS MESSAGE -->

        <?php if (isset($_GET['upload']) && $_GET['upload'] === 'success'): ?>

            <p class="upload-success">
                Your video has been uploaded successfully
                and is now available in our gallery!
            </p>

        <?php endif; ?>


        <!-- ERROR MESSAGE -->

        <?php if (!empty($statusMsg)): ?>

            <p class="upload-error">
                <?php echo htmlspecialchars($statusMsg); ?>
            </p>

        <?php endif; ?>


        <!-- DISPLAY VIDEOS -->

      
<div class="Dbvideos">

    <?php if (!empty($videos)): ?>

        <?php foreach ($videos as $row): ?>

            <?php

            $videoURL = $uploadPath . rawurlencode($row['file_name']);

            $extension = strtolower(
                pathinfo($row['file_name'], PATHINFO_EXTENSION)
            );

            $videoType = 'video/mp4';

            if ($extension === 'webm') {
                $videoType = 'video/webm';
            } elseif ($extension === 'mov') {
                $videoType = 'video/quicktime';
            }

            ?>

            <div class="video-card">

                <video controls preload="metadata" playsinline>

                    <source
                        src="<?php echo htmlspecialchars($videoURL); ?>"
                        type="<?php echo $videoType; ?>"
                    >

                    Your browser does not support video playback.

                </video>

                <div class="video-details">

                    <h3>
                        <?php echo htmlspecialchars($row['student_name']); ?>
                    </h3>

                    <p>
                        <strong>Technology:</strong>
                        <?php echo htmlspecialchars($row['technology']); ?>
                    </p>

                    <p>
                        <strong>Location:</strong>
                        <?php echo htmlspecialchars($row['location']); ?>
                    </p>

                    <p>
                        <?php echo nl2br(htmlspecialchars($row['description'] ?? '')); ?>
                    </p>

                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No videos uploaded yet. Be the first to share!</p>

    <?php endif; ?>

</div>


</section>


<!-- UPLOAD SECTION -->

<section class="gallery-upload-section" id="upload-section">

    <div class="container">

        <div class="gallery-upload-container">


            <!-- UPLOAD INTRODUCTION -->

            <div class="gallery-upload-intro">

                <span class="panel-kicker">
                    BE PART OF OUR STORY
                </span>

                <h2>Share Your Learning Experience</h2>

                <p>
                    Are you a student, parent or school working
                    with Binary Bridge Academy?

                    Upload your coding projects and learning
                    videos and let others see your achievements.
                </p>

                <div class="upload-benefit">
                    <span>✓</span>
                    Showcase your coding projects.
                </div>

                <div class="upload-benefit">
                    <span>✓</span>
                    Celebrate your learning achievements.
                </div>

                <div class="upload-benefit">
                    <span>✓</span>
                    Inspire other students to learn technology.
                </div>

            </div>


            <!-- UPLOAD FORM -->

            <div class="gallery-upload-form">

                <h3>Upload Your Video</h3>

                <p>
                    Complete the form below to submit your video.
                </p>

                <form
                    action="gallery.php"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    <div class="gallery-input-group">

                        <label>Student Name / School Name *</label>

                        <input
                            type="text"
                            name="student_name"
                            placeholder="Enter student or school name"
                            maxlength="150"
                            required
                        >

                    </div>


                    <div class="gallery-input-group">

                        <label>Technology Being Learned *</label>

                        <select name="technology" required>

                            <option value="">Select technology</option>

                            <option value="Scratch 3">Scratch 3</option>

                            <option value="HTML and CSS">HTML and CSS</option>

                            <option value="JavaScript">JavaScript</option>

                            <option value="Python">Python</option>

                            <option value="Artificial Intelligence">
                                Artificial Intelligence
                            </option>

                            <option value="Web Development">
                                Web Development
                            </option>

                            <option value="Robotics">Robotics</option>

                            <option value="Other">Other</option>

                        </select>

                    </div>


                    <div class="gallery-input-group">

                        <label>Location *</label>

                        <input
                            type="text"
                            name="location"
                            placeholder="e.g. Lagos, Nigeria"
                            maxlength="150"
                            required
                        >

                    </div>


                    <div class="gallery-input-group">

                        <label>Description</label>

                        <textarea
                            name="description"
                            rows="4"
                            maxlength="1000"
                            placeholder="Describe the project or learning activity..."
                        ></textarea>

                    </div>


                    <div class="gallery-input-group">

                        <label>Upload Video *</label>

                        <input
                            type="file"
                            name="media"
                            accept="video/mp4,video/webm,video/quicktime"
                            required
                        >

                        <small>
                            Maximum file size: 50MB.
                            Supported formats: MP4, WEBM and MOV.
                        </small>

                    </div>


                    <div class="gallery-consent">

                        <input
                            type="checkbox"
                            name="consent"
                            value="1"
                            required
                        >

                        <label>
                            I confirm that I have permission to
                            submit this video and authorise
                            Binary Bridge Academy to display it
                            publicly on the website.
                        </label>

                    </div>


                    <button
                        type="submit"
                        class="gallery-submit-btn"
                        name="submit"
                    >
                        Upload Video →
                    </button>


                    <small class="gallery-upload-note">
                        Your video will appear in the gallery
                        immediately after a successful upload.
                    </small>

                </form>

            </div>

        </div>

    </div>

</section>


<!-- FOOTER -->

<footer class="footer">

    <div class="container">

        <p>
            © <?php echo date("Y"); ?>
            Binary Bridge Academy.
            Learn, Build, and Innovate.
        </p>

    </div>

</footer>

</body>
</html>
