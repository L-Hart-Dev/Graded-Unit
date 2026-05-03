<?php

session_start();

require "classes/utils.php";

// Only logged-in users are allowed to edit posts.
if (!isset($_SESSION["username"])) {
header("Location: " . Utils::getProjectFilePath() . "/login.php");
    exit;
}

// A valid numeric post id is required before anything can be edited.
if (!isset($_GET["id"]) or !is_numeric($_GET["id"])) {
    header("Location: " . Utils::getProjectFilePath() . "/index.php");
    exit;
}

// Load the post so the page can check ownership and fill in the form.
require "classes/ddacollege.php";

$post = DdaCollege::getSinglePost($_GET["id"]);

// Only the post owner or an admin is allowed to make changes.
if (empty($post) or ($post["user_id"] != $_SESSION["user_id"] and (($_SESSION["is_admin"] ?? false) !== true))) {
    header("Location: " . Utils::getProjectFilePath() . "/index.php");
    exit;
}

$output = "";

// When the form is submitted, validate it before updating the post.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate the submitted title and body.
    $output = DdaCollege::validatePost();

    if (!$output) {
        // Save the changes, then return to the post page.
        DdaCollege::updatePost($_GET["id"]);

        header("Location: " . Utils::getProjectFilePath() . "/post.php?id=" . $_GET["id"]);
        exit;
    }
}

require "classes/components.php";

Components::pageHeader("Post", ["main", $_SESSION["theme"] ?? "light"], []);

?>

<h2>Edit Post</h2>

<form
    method="POST" 
    action="<?php echo $_SERVER["PHP_SELF"]; ?>?id=<?php echo $_GET["id"]; ?>"
    class="form auth-form"
>
    <label>Title</label>
    <input type="text" name="title" value="<?php
    
    if (isset($_POST["title"])) {
        // Reuse the submitted value after a validation error.
        echo Utils::escape($_POST["title"]);
    } else {
        // Otherwise, show the current saved title.
        echo Utils::escape($post["title"]);
    }
    
    ?>">

    <label>Body</label>
    <textarea name="body"><?php

    if (isset($_POST["body"])) {
        // Reuse the submitted value after a validation error.
        echo Utils::escape($_POST["body"]);
    } else {
        // Otherwise, show the current saved body.
        echo Utils::escape($post["body"]);
    }

    ?></textarea>

    <input class="button auth-submit" type="submit" name="submitButton" value="Apply changes">

    <?php if ($output) echo $output; ?>
</form>

<?php

Components::pageFooter();

?>