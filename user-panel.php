<?php
// Start the session so the account page can read the logged-in user details.
session_start();
require "classes/utils.php";

// Redirect to login if not signed in.
if (!isset($_SESSION["username"])) {
    header("Location: " . Utils::getProjectFilePath() . "/login.php");
    exit;
}

require "classes/components.php";
require "classes/ddacollege.php";

// Render the shared page header.
Components::pageHeader("User Page", ["main", $_SESSION["theme"] ?? "light"], []);

// Work out whether this user should see admin-only sections.
$isAdmin = (($_SESSION["is_admin"] ?? false) === true);
?>

<h2>Logged in as <?php echo htmlspecialchars($_SESSION["username"]); ?></h2>
<p>Account type: <?php echo $isAdmin ? "Admin" : "Standard user"; ?></p>
<p>Joined <?php echo htmlspecialchars($_SESSION["date_joined"]); ?></p>

<?php
// Load the signed-in user's content for the account summary page.
$posts = DdaCollege::getUserPosts($_SESSION["user_id"]);
$comments = DdaCollege::getUserComments($_SESSION["user_id"]);
$absenceRequests = [];

if ($isAdmin) {
    // Admins can also review all submitted absence requests.
    $absenceRequests = DdaCollege::getAllAbsences();
}

echo "<h3>Your posts</h3>";

if (empty($posts)) {
    echo "<p>No posts found.</p>";
} else {
    // List the user's posts with quick links back to the full post page.
    foreach ($posts as $post) {
        echo "<div class='post'>";
        echo "<h3><a href='post.php?id=" . urlencode($post['post_id']) . "'>" . htmlspecialchars($post['title']) . "</a></h3>";
        echo "<p>" . nl2br(htmlspecialchars($post['body'])) . "</p>";
        echo "<small>Published on " . htmlspecialchars($post['date_published']) . "</small>";
        echo "</div>";
    }
}

echo "<h3>Your comments</h3>";

if (empty($comments)) {
    echo "<p>No comments found.</p>";
} else {
    // Show each comment together with the post it belongs to.
    foreach ($comments as $comment) {
        echo "<div class='comment'>";
        echo "<h3>Comment on <a href='post.php?id=" . urlencode($comment['post_id']) . "'>" . htmlspecialchars($comment['post_title']) . "</a></h3>";
        echo "<p>" . nl2br(htmlspecialchars($comment['comment_text'])) . "</p>";
        echo "<small>" . htmlspecialchars($comment['created_at']) . "</small>";
        echo "</div>";
    }
}

if ($isAdmin) {
    echo "<h3>Absence requests</h3>";

    if (empty($absenceRequests)) {
        echo "<p>No absence requests found.</p>";
    } else {
        // Show all absence requests in one place for admin review.
        foreach ($absenceRequests as $absenceRequest) {
            echo "<div class='post'>";
            echo "<h3>" . htmlspecialchars($absenceRequest['username']) . "</h3>";
            echo "<p>Date of absence: " . htmlspecialchars($absenceRequest['date']) . "</p>";
            echo "<p>Reason: " . nl2br(htmlspecialchars($absenceRequest['reason'])) . "</p>";
            echo "<small>Requested on " . htmlspecialchars($absenceRequest['created_at']) . "</small>";
            echo "</div>";
        }
    }
}
?>

<?php Components::pageFooter(); ?>
 