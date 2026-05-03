<?php

session_start();

require "classes/utils.php";

// Only logged-in users are allowed to delete replies.
if (!isset($_SESSION["username"])) {
	header("Location: " . Utils::getProjectFilePath() . "/login.php");
	exit;
}

// A numeric reply id is required before the reply can be deleted.
if (!isset($_GET["id"]) or !is_numeric($_GET["id"])) {
	header("Location: " . Utils::getProjectFilePath() . "/forum.php");
	exit;
}

require "classes/ddacollege.php";

// Load the reply so the page can confirm access and show a preview.
$comment = DdaCollege::getCommentById($_GET["id"]);

// Only the reply owner or an admin is allowed to delete it.
if (empty($comment) or ($comment["user_id"] != $_SESSION["user_id"] and (($_SESSION["is_admin"] ?? false) !== true))) {
	header("Location: " . Utils::getProjectFilePath() . "/forum.php");
	exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	// Keep the post id before deleting so the user can be redirected back to it.
	$postId = $comment["post_id"];

	// Delete the reply after the user confirms the action.
	DdaCollege::deleteComment($_GET["id"]);

	header("Location: " . Utils::getProjectFilePath() . "/post.php?id=" . $postId);
	exit;
}

$replyPreview = Utils::escape($comment["comment_text"]);

require "classes/components.php";

Components::pageHeader("Delete Reply", ["main", $_SESSION["theme"] ?? "light"], []);

?>

<h2>Delete Reply?</h2>

<p><?php echo nl2br($replyPreview); ?></p>

<form
	method="POST"
	action="<?php echo $_SERVER["PHP_SELF"]; ?>?id=<?php echo $_GET["id"]; ?>"
	class="form dialogue"
>
	<input type="submit" name="deleteSubmit" value="Yes" class="button dialogue-button danger">

	<a href="post.php?id=<?php echo $comment["post_id"]; ?>" class="button dialogue-button">No</a>
</form>

<?php

Components::pageFooter();

?>