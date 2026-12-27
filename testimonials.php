
<?php

session_start();

require_once "config.php";


// Generate security token

if (empty($_SESSION["testimonial_token"])) {

    $_SESSION["testimonial_token"] = bin2hex(random_bytes(32));

}


// Fetch approved testimonials only

$stmt = $pdo->query(

    "SELECT * FROM testimonials

     WHERE status = 1

     ORDER BY created_at DESC"

);

$testimonials = $stmt->fetchAll();


// Calculate average rating

$averageStmt = $pdo->query(

    "SELECT AVG(rating) FROM testimonials WHERE status = 1"

);

$averageRating = $averageStmt->fetchColumn();

$averageRating = $averageRating ? round($averageRating, 1) : 0;


// Total approved testimonials

$totalReviews = count($testimonials);


// Display messages

$message = $_SESSION["testimonial_message"] ?? "";

$messageType = $_SESSION["testimonial_message_type"] ?? "";

unset(
    $_SESSION["testimonial_message"],
    $_SESSION["testimonial_message_type"]
);


function e($value) {

    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Testimonials | Binary Bridge Academy</title>

    <meta name="description"
          content="Read reviews and experiences from students, parents and schools learning with Binary Bridge Academy.">

    <link rel="stylesheet" href="style.css">

</head>

<body>


<!-- HEADER -->

 <header class="header">
    <div class="container nav-wrap">
      <a class="brand" href="#home" aria-label="Binary Bridge Academy home">
        <img src="images/binary-bridge-logo.png" alt="Binary Bridge Academy logo">
      </a>
      <input type="checkbox" id="menu-toggle" aria-label="Toggle navigation">
      <label class="menu-button" for="menu-toggle"><span></span><span></span><span></span></label>
      <nav class="nav">
        <a class="active" href="#home">Home</a>
        <a href="#about">About us</a>
        <a href="#programs">Our programs</a>
        <a href="#why-us">Why choose us</a>
        <a href="#contact">Contact</a>
        <a href="testimonials.php">Testimonials</a>
        <a class="nav-cta" href="gallery.php">Gallery <span>↗</span></a>
      </nav>
    </div>
  </header>



<!-- TESTIMONIAL HERO -->

<section class="testimonial-hero">

    <div class="container">

        <span class="panel-kicker">STUDENT & CLIENT EXPERIENCES</span>

        <h1>What People Say About <span>Binary Bridge Academy</span></h1>

        <p>

            Discover the experiences of students, parents and schools
            that have trusted us to deliver quality coding and technology
            education.

        </p>

        <a href="#submit-review" class="testimonial-cta">

            Share Your Experience →

        </a>

    </div>

</section>



<!-- TESTIMONIAL STATISTICS -->

<section class="testimonial-stat-section">

    <div class="container">

        <div class="testimonial-stat">

            <h2><?= number_format($averageRating, 1) ?>/5</h2>

            <div class="rating-stars">

                <?php

                for ($i = 1; $i <= 5; $i++) {

                    echo $i <= round($averageRating) ? "★" : "☆";

                }

                ?>

            </div>

            <p>Average Client Rating</p>

        </div>


        <div class="testimonial-stat">

            <h2><?= $totalReviews ?></h2>

            <p>Approved Testimonials</p>

        </div>


        <div class="testimonial-stat">

            <h2>100%</h2>

            <p>Committed to Learning</p>

        </div>

    </div>

</section>



<!-- TESTIMONIAL DISPLAY -->

<section class="testimonial-section">

    <div class="container">


        <div class="testimonial-heading">

            <span class="panel-kicker">REAL EXPERIENCES</span>

            <h2>Hear From Our Learning Community</h2>

            <p>

                Feedback from people who have experienced our
                technology training programmes.

            </p>

        </div>



        <div class="testimonial-grid">


            <?php if ($totalReviews > 0): ?>


                <?php foreach ($testimonials as $review): ?>


                    <div class="testimonial-card">


                        <div class="testimonial-card-top">

                            <span class="quote-icon">“</span>


                            <div class="review-stars">

                                <?= str_repeat("★", (int)$review["rating"]) ?>

                                <?= str_repeat("☆", 5 - (int)$review["rating"]) ?>

                            </div>

                        </div>


                        <p class="testimonial-feedback">

                            <?= nl2br(e($review["feedback"])) ?>

                        </p>


                        <div class="testimonial-client">


                            <div class="client-avatar">

                                <?= e(strtoupper(substr($review["client_name"], 0, 1))) ?>

                            </div>


                            <div class="client-information">

                                <h3><?= e($review["client_name"]) ?></h3>


                                <?php if (!empty($review["organization"])): ?>

                                    <p><?= e($review["organization"]) ?></p>

                                <?php endif; ?>


                                <small>

                                    <?= e($review["technology"]) ?>

                                    <?php if (!empty($review["location"])): ?>

                                        · <?= e($review["location"]) ?>

                                    <?php endif; ?>

                                </small>

                            </div>

                        </div>


                    </div>


                <?php endforeach; ?>


            <?php else: ?>


                <div class="testimonial-empty">

                    <h3>Be the First to Share Your Experience!</h3>

                    <p>

                        We would love to hear about your learning
                        experience with Binary Bridge Academy.

                    </p>

                </div>


            <?php endif; ?>


        </div>

    </div>

</section>



<!-- SUBMIT TESTIMONIAL -->

<section class="testimonial-form-section" id="submit-review">

    <div class="container">

        <div class="testimonial-form-container">


            <div class="testimonial-form-intro">

                <span class="panel-kicker">YOUR EXPERIENCE MATTERS</span>

                <h2>Share Your Experience With Us</h2>

                <p>

                    Have you learned coding or technology with
                    Binary Bridge Academy? Tell us how your experience
                    has been. Your feedback can inspire someone
                    else to begin their technology journey.

                </p>


                <div class="testimonial-benefit">

                    <span>✓</span>

                    Help others discover quality technology education.

                </div>


                <div class="testimonial-benefit">

                    <span>✓</span>

                    Celebrate your learning achievements.

                </div>


                <div class="testimonial-benefit">

                    <span>✓</span>

                    Help us improve our training programmes.

                </div>

            </div>



            <div class="testimonial-form-box">


                <h3>Submit Your Testimonial</h3>

                <p>Fields marked with * are required.</p>


                <?php if ($message): ?>

                    <div class="testimonial-alert <?= e($messageType) ?>">

                        <?= e($message) ?>

                    </div>

                <?php endif; ?>


                <form action="submit_testimonial.php"
                      method="POST">


                    <input
                        type="hidden"
                        name="testimonial_token"
                        value="<?= e($_SESSION["testimonial_token"]) ?>"
                    >


                    <!-- Honeypot spam field -->

                    <div class="website-field" aria-hidden="true">

                        <label>Leave this field empty</label>

                        <input type="text" name="website" tabindex="-1" autocomplete="off">

                    </div>


                    <div class="testimonial-input-group">

                        <label>Full Name *</label>

                        <input
                            type="text"
                            name="client_name"
                            placeholder="Enter your full name"
                            maxlength="150"
                            required
                        >

                    </div>


                    <div class="testimonial-input-group">

                        <label>School / Organisation</label>

                        <input
                            type="text"
                            name="organization"
                            placeholder="Enter your school or organisation"
                            maxlength="150"
                        >

                    </div>


                    <div class="testimonial-input-group">

                        <label>Technology or Course Learned *</label>

                        <select name="technology" required>

                            <option value="">Select a programme</option>

                            <option value="Scratch 3">Scratch 3</option>

                            <option value="HTML and CSS">HTML and CSS</option>

                            <option value="JavaScript">JavaScript</option>

                            <option value="Python">Python</option>

                            <option value="Artificial Intelligence">Artificial Intelligence</option>

                            <option value="Web Development">Web Development</option>

                            <option value="Robotics">Robotics</option>

                            <option value="Other">Other</option>

                        </select>

                    </div>


                    <div class="testimonial-input-group">

                        <label>Location</label>

                        <input
                            type="text"
                            name="location"
                            placeholder="e.g. Lagos, Nigeria"
                            maxlength="150"
                        >

                    </div>


                    <div class="testimonial-input-group">

                        <label>Rate Your Experience *</label>

                        <div class="rating-input">

                            <?php for ($i = 5; $i >= 1; $i--): ?>

                                <input
                                    type="radio"
                                    id="rating<?= $i ?>"
                                    name="rating"
                                    value="<?= $i ?>"
                                    required
                                >

                                <label for="rating<?= $i ?>">★</label>

                            <?php endfor; ?>

                        </div>

                    </div>


                    <div class="testimonial-input-group">

                        <label>Your Feedback *</label>

                        <textarea
                            name="feedback"
                            rows="5"
                            minlength="10"
                            maxlength="2000"
                            placeholder="Tell us about your experience..."
                            required
                        ></textarea>

                    </div>


                    <div class="testimonial-consent">

                        <input
                            type="checkbox"
                            name="consent"
                            value="1"
                            required
                        >

                        <label>

                            I give Binary Bridge Academy permission
                            to display my feedback publicly.

                        </label>

                    </div>


                    <button type="submit" class="testimonial-submit">

                        Submit Testimonial →

                    </button>


                    <small class="testimonial-privacy">

                        Your feedback will be reviewed by our
                        administrator before publication.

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

            © <?= date("Y") ?> Binary Bridge Academy.

            Learn, Build, and Innovate.

        </p>

    </div>

</footer>


</body>

</html>
