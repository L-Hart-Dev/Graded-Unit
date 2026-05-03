<?php

session_start();

require "classes/utils.php";

// A numeric post id is required before the page can load a post.
if (!isset($_GET["id"]) or !is_numeric($_GET["id"])) {
    header("Location: " . Utils::getProjectFilePath() . "/index.php");
    exit;
}

require "classes/components.php";

Components::pageHeader("Post", ["main", $_SESSION["theme"] ?? "light"], []);

require "classes/ddacollege.php";

// Load the selected post and all of its replies.
$post = DdaCollege::getSinglePost($_GET["id"]);
$comments = DdaCollege::getCommentsForPost($_GET["id"]);
$commentsByParent = [];

// Group replies by parent id so nested replies can be rendered as threads.
foreach ($comments as $comment) {
    $parentCommentId = $comment["parent_comment_id"] ?? 0;

    if (!isset($commentsByParent[$parentCommentId])) {
        $commentsByParent[$parentCommentId] = [];
    }

    $commentsByParent[$parentCommentId][] = $comment;
}

$renderReplies = function ($parentCommentId = 0, $depth = 0) use (&$renderReplies, $commentsByParent) {
    if (empty($commentsByParent[$parentCommentId])) {
        return;
    }

    // Render every reply under the current parent, then repeat for child replies.
    foreach ($commentsByParent[$parentCommentId] as $comment) {
        ?>
        <article class="comment<?php if ($depth > 0) echo ' comment-nested'; ?>" style="--comment-depth: <?php echo $depth; ?>;">
            <p class="comment-meta">
                <?php echo Utils::escape($comment["username"]); ?> replied on
                <?php echo date("l jS \\of F Y", strtotime($comment["created_at"])); ?>
            </p>
            <p class="comment-body"><?php echo nl2br(Utils::escape($comment["comment_text"])); ?></p>

            <?php if (isset($_SESSION["username"])): ?>
                <!-- Show actions only to signed-in users. -->
                <p class="comment-actions">
                    <a href="reply-post.php?id=<?php echo $_GET["id"]; ?>&replyTo=<?php echo $comment["comment_id"]; ?>">Reply</a>
                    <?php if ((int) $comment["user_id"] === (int) ($_SESSION["user_id"] ?? 0) || (($_SESSION["is_admin"] ?? false) === true)): ?>
                        |
                        <a href="delete-reply.php?id=<?php echo $comment["comment_id"]; ?>">Delete</a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>

            <?php $renderReplies($comment["comment_id"], $depth + 1); ?>
        </article>
        <?php
    }
};

Components::displaySinglePost($post);

?>

<!-- Show the reply list below the main post. -->
<section class="comments-section" >
    <h3>Replies</h3>

    <?php if (empty($comments)): ?>
        <p>No replies yet.</p>
    <?php else: ?>
        <?php $renderReplies(); ?>
    <?php endif; ?>
</section>

<?php

Components::pageFooter();

?>