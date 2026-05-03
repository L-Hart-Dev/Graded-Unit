<?php

session_start();

require "classes/utils.php";

// Only logged-in users are allowed to create posts.
if (!isset($_SESSION["username"])) {
    header("Location: " . Utils::getProjectFilePath() . "/login.php");
    exit;
}

$output = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require ("classes/ddacollege.php");

    // Validate the submitted title and body before saving anything.
    $output = DdaCollege::validatePost();

    if (!$output) {
        // Create the post, then redirect to the new post page.
        $postId = DdaCollege::createPost();

        header("Location: " . Utils::getProjectFilePath() . "/post.php?id=" . $postId);
        exit;
    }
}

require "classes/components.php";

Components::pageHeader("Create Post", ["main", $_SESSION["theme"] ?? "light"], []);

?>

<h2>Create a New Post</h2>

<form method="POST" action="<?php echo $_SERVER["PHP_SELF"] ?>" class="form auth-form">
    <label>Title</label>
    <input type="text" name="title" value="<?php
    
    if (isset($_POST["title"])) {
        // Keep the submitted value in the form if validation fails.
        echo Utils::escape($_POST["title"]);
    }

    ?>">

    <label>Body</label>
    <textarea name="body"><?php

    if (isset($_POST["body"])) {
        // Keep the submitted value in the form if validation fails.
        echo Utils::escape($_POST["body"]);
    }

    ?></textarea>

    <input class="button auth-submit" type="submit" name="submitButton" value="Create Post">

    <?php if ($output) echo $output; ?>
</form>

<?php

Components::pageFooter();

?>