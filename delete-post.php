<?php

session_start();

require "classes/utils.php";

// Only logged-in users are allowed to delete posts.
if (!isset($_SESSION["username"])) {
	header("Location: " . Utils::getProjectFilePath() . "/forum.php");
    exit;
}

// A valid post id and title are required before showing the confirmation page.
if (!isset($_GET["id"]) or !is_numeric($_GET["id"]) or !isset($_GET["title"])) {
    header("Location: " . Utils::getProjectFilePath() . "/forum.php");
    exit;
}

// Load the post so the page can confirm access.
require "classes/ddacollege.php";

$post = DdaCollege::getSinglePost($_GET["id"]);

// Only the post owner or an admin is allowed to delete it.
if (empty($post) or ($post["user_id"] != $_SESSION["user_id"] and (($_SESSION["is_admin"] ?? false) !== true))) {
    header("Location: " . Utils::getProjectFilePath() . "/forum.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Delete the post after the user confirms the action.
    DdaCollege::deletePost($_GET["id"]);

    header("Location: " . Utils::getProjectFilePath() . "/forum.php");
    exit;
}

$title = Utils::escape($_GET["title"]);

require "classes/components.php";

Components::pageHeader("Post", ["main", $_SESSION["theme"] ?? "light"], []);

?>

<h2>Delete Post "<?php echo $title; ?>"?</h2>

<form
    method="POST" 
    action="<?php echo $_SERVER["PHP_SELF"]; ?>?id=<?php echo $_GET["id"]; ?>&title=<?php echo $title; ?>"
    class="form dialogue"
>
    <input type="submit" name="deleteSubmit" value="Yes" class="button dialogue-button danger">
    
    <a href="forum.php" class="button dialogue-button">No</a>
</form>

<?php

Components::pageFooter();

?>