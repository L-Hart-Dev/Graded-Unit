<div class="post">
    <h3 class="post-title">
        <!-- Generate a link to view the full post, using the post ID -->
        <a href="post.php?id=<?php echo $postId; ?>">
            <?php echo $title; ?> <!-- Display the post title -->
        </a>
    </h3>

    <p class="post-meta">
        <!-- Show the publication date and the author's name as a link to their feed -->
        Posted on <?php echo $displayDate; ?> by
        <a href="feed.php?username=<?php echo $author; ?>">
            <?php echo $author; ?>
        </a>
    </p>

    <?php
    // Check if a user is logged in (session variable "username" exists)
    // And either the logged-in user is the author of this post,
    // or the logged-in user is an administrator (is_admin flag is true)
    if (isset($_SESSION["username"]) and ($_SESSION["username"] === $author or (($_SESSION["is_admin"] ?? false) === true))):
    ?>

        <!-- If the condition passes, show an unordered list of post control links -->
        <ul class="post-controls">
            <!-- Link to edit this post, passing the post ID as a query parameter -->
            <li><a href="edit-post.php?id=<?php echo $postId; ?>">Edit</a></li>
            <!-- Link to delete this post, passing both the post ID and the title (for confirmation or display) -->
            <li><a href="delete-post.php?id=<?php echo $postId; ?>&title=<?php echo $title; ?>">Delete</a></li>
        </ul>

    <?php endif; ?> <!-- End of the conditional block for post controls -->
</div>