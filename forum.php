<?php
// Start the session so the user details are available.
session_start();

require "classes/components.php";

// Render the shared page header.
Components::pageHeader("Forum", ["main", $_SESSION["theme"] ?? "light"], []);


require "classes/ddacollege.php";

$posts = [];
$heading = "All Posts";

// Show either every post or just posts from one user when a username filter is present.
if (isset($_GET["username"])) {
    // Build a heading that explains which filtered results are being shown.
    $posts = DdaCollege::getAllPosts(SQL::$getAllPostsFromUser, [$_GET["username"]]);
    $heading .= " by " . $_GET["username"];
} else {
    // Default to the full forum feed.
    $posts = DdaCollege::getAllPosts(SQL::$getAllPosts);
} 

?>

<h1>Welcome to the forum page</h1>

<h1><a href="create-post.php">Create Post</a></h1>

<?php 

// Render the results as post preview cards.
echo "<h2>" . htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') . "</h2>";
Components::displayAllPostPreviews($posts);
Components::pageFooter();

?>

