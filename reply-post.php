<?php

session_start();

require "classes/utils.php";

// Only logged-in users are allowed to submit replies.
if (!isset($_SESSION["username"])) {
	header("Location: " . Utils::getProjectFilePath() . "/login.php");
	exit;
}

// A reply must always point to a numeric post id.
if (!isset($_GET["id"]) or !is_numeric($_GET["id"])) {
	header("Location: " . Utils::getProjectFilePath() . "/index.php");
	exit;
}

require "classes/ddacollege.php";

// Load the post first so the page can show the user what they are replying to.
$post = DdaCollege::getSinglePost($_GET["id"]);

$parentComment = null;

// If the user is replying to another reply, make sure it belongs to this post.
if (isset($_GET["replyTo"])) {
	if (!is_numeric($_GET["replyTo"])) {
		header("Location: " . Utils::getProjectFilePath() . "/post.php?id=" . $_GET["id"]);
		exit;
	}

	$parentComment = DdaCollege::getSingleComment($_GET["replyTo"], $_GET["id"]);

	if (empty($parentComment)) {
		header("Location: " . Utils::getProjectFilePath() . "/post.php?id=" . $_GET["id"]);
		exit;
	}
}

if (empty($post)) {
	header("Location: " . Utils::getProjectFilePath() . "/index.php");
	exit;
}

$output = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	// Validate the reply text before saving anything to the database.
	$output = DdaCollege::validateReply();

	if (!$output) {
		// Save either a top-level reply or a nested reply.
		DdaCollege::replyToComment(
			$_GET["id"],
			$_SESSION["user_id"],
			$parentComment["comment_id"] ?? null,
			$_POST["replyText"]
		);

		header("Location: " . Utils::getProjectFilePath() . "/post.php?id=" . $_GET["id"]);
		exit;
	}
}

require "classes/components.php";

Components::pageHeader("Reply to Post", ["main", $_SESSION["theme"] ?? "light"], []);

?>

<h2><?php echo $parentComment ? "Reply to Reply" : "Reply to Post"; ?></h2>

<!-- Show the original post above the form for context. -->
<div class="post reply-context">
	<h3 class="post-title"><?php echo Utils::escape($post["title"]); ?></h3>
	<p class="post-meta">
		Posted by <?php echo Utils::escape($post["username"]); ?>
	</p>
</div>

<?php if ($parentComment): ?>
	<!-- Show the reply being answered when creating a nested reply. -->
	<div class="comment reply-context reply-parent-preview">
		<p class="comment-meta">
			Replying to <?php echo Utils::escape($parentComment["username"]); ?>
		</p>
		<p class="comment-body"><?php echo nl2br(Utils::escape($parentComment["comment_text"])); ?></p>
	</div>
<?php endif; ?>

<!-- Keep the reply form on its own page, using the same form styling as the rest of the site. -->
<form
	method="POST"
	action="<?php echo $_SERVER["PHP_SELF"]; ?>?id=<?php echo $_GET["id"]; ?><?php if ($parentComment) echo "&replyTo=" . $parentComment["comment_id"]; ?>"
	class="form auth-form"
>
	<label>Reply</label>
	<textarea name="replyText"><?php

	if (isset($_POST["replyText"])) {
		// Reuse the submitted text after a validation error.
		echo Utils::escape($_POST["replyText"]);
	}

	?></textarea>

	<input class="button auth-submit" type="submit" name="submitButton" value="Post Reply">

	<?php if ($output) echo $output; ?>
</form>

<?php

Components::pageFooter();

?>
