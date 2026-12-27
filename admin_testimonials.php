
<?php

session_start();

require_once "config.php";


// Protect the page

if (empty($_SESSION["admin_id"])) {

    header("Location: admin_login.php");

    exit;

}


// Escape output

function e($value) {

    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");

}


// Get statistics

$total = $pdo->query(

    "SELECT COUNT(*) FROM testimonials"

)->fetchColumn();


$pending = $pdo->query(

    "SELECT COUNT(*) FROM testimonials WHERE status = 0"

)->fetchColumn();


$approved = $pdo->query(

    "SELECT COUNT(*) FROM testimonials WHERE status = 1"

)->fetchColumn();


$average = $pdo->query(

    "SELECT AVG(rating) FROM testimonials WHERE status = 1"

)->fetchColumn();


// Filter testimonials

$filter = $_GET["filter"] ?? "all";

if (!in_array($filter, ["all", "pending", "approved"], true)) {

    $filter = "all";

}


// Fetch records

$sql = "SELECT * FROM testimonials";


if ($filter === "pending") {

    $sql .= " WHERE status = 0";

} elseif ($filter === "approved") {

    $sql .= " WHERE status = 1";

}


$sql .= " ORDER BY created_at DESC";

$reviews = $pdo->query($sql)->fetchAll();


// Flash messages

$message = $_SESSION["admin_testimonial_message"] ?? "";

unset($_SESSION["admin_testimonial_message"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Testimonials | Binary Bridge Academy</title>

    <link rel="stylesheet" href="style.css">

</head>

<body class="dashboard-body">


<!-- ADMIN SIDEBAR -->

<aside class="admin-sidebar">

    <h4>MAIN MENU</h4>


    <a href="admin_dashboard.php" class="sidebar-link">

        <span>▦</span> Dashboard

    </a>


    <a href="admin_dashboard.php?filter=all" class="sidebar-link">

        <span>▣</span> Gallery Uploads

    </a>


    <a href="admin_testimonials.php" class="sidebar-link active">

        <span>★</span> Testimonials

    </a>


    <h4>WEBSITE</h4>


    <a href="testimonials.php" target="_blank" class="sidebar-link">

        <span>◉</span> View Testimonials

    </a>


    <a href="gallery.php" target="_blank" class="sidebar-link">

        <span>▤</span> View Gallery

    </a>


    <a href="index.html" target="_blank" class="sidebar-link">

        <span>⌂</span> Visit Website

    </a>


    <a href="admin_logout.php" class="sidebar-link logout-link">

        <span>↪</span> Logout

    </a>

</aside>



<!-- MAIN DASHBOARD -->

<main class="dashboard-main">


    <div class="dashboard-topbar">

        <div>

            <h2>Testimonial Management</h2>

            <p>Review, approve and manage client feedback.</p>

        </div>


        <div class="admin-profile">

            <div class="admin-avatar">A</div>

            <div>

                <strong><?= e($_SESSION["admin_username"]) ?></strong>

                <small>Administrator</small>

            </div>

        </div>

    </div>



    <!-- STATISTICS -->

    <div class="dashboard-stats">


        <div class="stat-card">

            <div class="stat-icon blue">★</div>

            <div>

                <p>Total Reviews</p>

                <h2><?= $total ?></h2>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon orange">◷</div>

            <div>

                <p>Pending Reviews</p>

                <h2><?= $pending ?></h2>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon green">✓</div>

            <div>

                <p>Approved Reviews</p>

                <h2><?= $approved ?></h2>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon cyan">★</div>

            <div>

                <p>Average Rating</p>

                <h2><?= $average ? number_format($average, 1) : "0.0" ?></h2>

            </div>

        </div>


    </div>



    <!-- MANAGEMENT AREA -->

    <section class="admin-content">


        <div class="admin-content-heading">

            <div>

                <h2>Client Feedback</h2>

                <p>Manage testimonials submitted by students and schools.</p>

            </div>


            <a href="testimonials.php"
               target="_blank"
               class="view-gallery-btn">

                View Public Page ↗

            </a>

        </div>



        <?php if ($message): ?>

            <div class="gallery-alert success">

                <?= e($message) ?>

            </div>

        <?php endif; ?>



        <!-- FILTERS -->

        <div class="admin-filters">


            <a href="admin_testimonials.php?filter=all"
               class="<?= $filter === 'all' ? 'selected' : '' ?>">

                All Reviews (<?= $total ?>)

            </a>


            <a href="admin_testimonials.php?filter=pending"
               class="<?= $filter === 'pending' ? 'selected' : '' ?>">

                Pending (<?= $pending ?>)

            </a>


            <a href="admin_testimonials.php?filter=approved"
               class="<?= $filter === 'approved' ? 'selected' : '' ?>">

                Approved (<?= $approved ?>)

            </a>


        </div>



        <!-- TESTIMONIAL CARDS -->

        <div class="admin-testimonial-grid">


            <?php if (count($reviews) > 0): ?>


                <?php foreach ($reviews as $review): ?>


                    <div class="admin-testimonial-card">


                        <div class="admin-review-header">


                            <div class="admin-review-avatar">

                                <?= e(strtoupper(substr($review["client_name"], 0, 1))) ?>

                            </div>


                            <div class="admin-review-name">

                                <h3><?= e($review["client_name"]) ?></h3>

                                <small><?= e($review["organization"]) ?></small>

                            </div>


                            <?php if ($review["status"] == 1): ?>

                                <span class="status-approved">

                                    Approved

                                </span>

                            <?php else: ?>

                                <span class="status-pending">

                                    Pending

                                </span>

                            <?php endif; ?>


                        </div>



                        <div class="admin-review-stars">

                            <?= str_repeat("★", (int)$review["rating"]) ?>

                            <?= str_repeat("☆", 5 - (int)$review["rating"]) ?>

                        </div>



                        <p class="admin-review-feedback">

                            <?= nl2br(e($review["feedback"])) ?>

                        </p>



                        <div class="admin-review-info">

                            <p>

                                <strong>Technology:</strong>

                                <?= e($review["technology"]) ?>

                            </p>


                            <p>

                                <strong>Location:</strong>

                                <?= e($review["location"] ?: "Not provided") ?>

                            </p>


                            <small>

                                Submitted:

                                <?= date("M d, Y", strtotime($review["created_at"])) ?>

                            </small>

                        </div>



                        <!-- APPROVE AND DELETE -->

                        <div class="admin-review-actions">


                            <?php if ($review["status"] == 0): ?>


                                <form action="testimonial_action.php"
                                      method="POST">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e($_SESSION["admin_csrf"]) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$review["id"] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="approve"
                                    >

                                    <button type="submit" class="approve-btn">

                                        ✓ Approve

                                    </button>

                                </form>


                            <?php else: ?>


                                <span class="published-label">

                                    ✓ Published

                                </span>


                            <?php endif; ?>



                            <form
                                action="testimonial_action.php"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this testimonial?');"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= e($_SESSION["admin_csrf"]) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$review["id"] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="action"
                                    value="delete"
                                >

                                <button type="submit" class="delete-btn">

                                    Delete

                                </button>

                            </form>


                        </div>


                    </div>


                <?php endforeach; ?>


            <?php else: ?>


                <div class="admin-empty">

                    <h3>No testimonials found</h3>

                    <p>There are no reviews under this category yet.</p>

                </div>


            <?php endif; ?>


        </div>


    </section>


</main>

</body>
</html>
