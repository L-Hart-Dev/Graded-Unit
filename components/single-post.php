<div class="post">
    <!-- Display the post title inside an h2 heading -->
    <h2 class="post-title"><?php echo $title; ?></h2>

    <p class="post-meta">
        <!-- Show the formatted date and link to the author's personal feed -->
        Posted on <?php echo $displayDate; ?> by 
        <a href="feed.php?username=<?php echo $author; ?>">
            <?php echo $author; ?>
        </a>
    </p>

    <?php
    // Only show the post controls (Edit, Delete, Reply) if a user is logged in
    if (isset($_SESSION["username"])):
    ?>
        <ul class="post-controls">
            <?php
            // If the logged‑in user is the author OR an admin, show Edit and Delete links
            if ($_SESSION["username"] === $author or (($_SESSION["is_admin"] ?? false) === true)):
            ?>
                <!-- Link to edit the post, passing the post ID -->
                <li><a href="edit-post.php?id=<?php echo $postId; ?>">Edit</a></li>
                <!-- Link to delete the post, passing both ID and title (for confirmation or display) -->
                <li><a href="delete-post.php?id=<?php echo $postId; ?>&title=<?php echo $title; ?>">Delete</a></li>
            <?php endif; ?>
            <!-- Reply link is shown to any logged‑in user regardless of authorship -->
            <li><a href="reply-post.php?id=<?php echo $postId; ?>">Reply</a></li>
        </ul>
    <?php endif; ?>

    <!-- Display the post body, converting newlines to HTML <br> tags for proper formatting -->
    <p class="post-body"><?php echo nl2br($body); ?></p>
</div>