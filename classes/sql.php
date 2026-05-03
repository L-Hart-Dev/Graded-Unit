<?php

class SQL {
    // Fetch every forum post with the username of the author.
    public static $getAllPosts = "SELECT
    post_id, title, body, date_published, username, posts.user_id
    FROM posts INNER JOIN users
    ON posts.user_id = users.user_id
    ORDER BY date_published DESC";

    // Fetch posts written by one specific user.
    public static $getAllPostsFromUser = "SELECT
    post_id, title, body, date_published, username, posts.user_id
    FROM posts INNER JOIN users
    ON posts.user_id = users.user_id
    WHERE posts.user_id = ?
    ORDER BY date_published DESC";

    // Fetch one post so it can be shown on its own page.
    public static $getSinglePost = "SELECT
    post_id, title, body, date_published, username, posts.user_id
    FROM posts INNER JOIN users
    ON posts.user_id = users.user_id
    WHERE post_id = ?";

    // Get every reply for one post so the post page can list them in order.
    public static $getCommentsForPost = "SELECT
    comment_id, comments.post_id, comments.user_id, parent_comment_id, comment_text, created_at, username
    FROM comments INNER JOIN users
    ON comments.user_id = users.user_id
    WHERE comments.post_id = ?
    ORDER BY created_at ASC";

    // Get one reply and confirm it belongs to the current post.
    public static $getSingleComment = "SELECT
    comment_id, comments.post_id, comments.user_id, parent_comment_id, comment_text, created_at, username
    FROM comments INNER JOIN users
    ON comments.user_id = users.user_id
    WHERE comment_id = ? AND comments.post_id = ?";

    // Fetch one reply by id, usually before deleting it.
    public static $getCommentById = "SELECT
    comment_id, comments.post_id, comments.user_id, parent_comment_id, comment_text, created_at, username
    FROM comments INNER JOIN users
    ON comments.user_id = users.user_id
    WHERE comment_id = ?";

    // Fetch all replies written by one user for the profile page.
    public static $getUserComments = "SELECT
    comment_id, comments.post_id, comments.user_id, parent_comment_id, comment_text, created_at, username, title AS post_title
    FROM comments INNER JOIN users
    ON comments.user_id = users.user_id
    INNER JOIN posts
    ON comments.post_id = posts.post_id
    WHERE comments.user_id = ?
    ORDER BY comments.created_at DESC";

    // Fetch absence requests for one logged-in user.
    public static $getAbsences = "SELECT
    absence_id, user_id, date, reason, created_at
    FROM absences
    WHERE user_id = ?
    ORDER BY created_at DESC";

    // Fetch every absence request for the admin view.
    public static $getAllAbsences = "SELECT
    absence_id, absences.user_id, username, date, reason, created_at
    FROM absences INNER JOIN users
    ON absences.user_id = users.user_id
    ORDER BY created_at DESC";


    // Fetch one user record during login or registration checks.
    public static $getUser = "SELECT
    user_id, username, password, is_admin, date_joined
    FROM users
    WHERE username = ?";

    // Fetch the date a user joined.
    public static $getUserJoinedDate = "SELECT 
    date_joined
    FROM users
    WHERE user_id = ?";

    // Insert a new user account.
    public static $createUser = "INSERT INTO users
    (username, email, password)
    VALUES (?, ?, ?)";

    // Insert a new forum post.
    public static $createPost = "INSERT INTO posts
    (title, body, user_id)
    VALUES (?, ?, ?)";

    // Insert a new absence request.
    public static $createAbsence = "INSERT INTO absences
    (user_id, date, reason)
    VALUES (?, ?, ?)";

    // Update the title and body of an existing post.
    public static $updatePost = "UPDATE posts
    SET title = ?, body = ?
    WHERE post_id = ?";

    // Save a new reply, with an optional parent reply for nested conversations.
    public static $replyToComment = "INSERT INTO comments
    (post_id, user_id, parent_comment_id, comment_text, created_at)
    VALUES (?, ?, ?, ?, NOW())";

    // Delete a reply by id.
    public static $deleteComment = "DELETE FROM comments WHERE comment_id = ?";

    // Delete a post by id.
    public static $deletePost = "DELETE FROM posts WHERE post_id = ?";
}