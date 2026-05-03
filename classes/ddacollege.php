<?php

require_once "classes/connection.php";
require_once "classes/sql.php";
require_once "classes/utils.php";

class DdaCollege
{
    /**
    * Refresh the logged-in user's id and admin flag from the database.
     */
    public static function getCurrentSessionUserId()
    {
        if (!isset($_SESSION["username"])) {
            return null;
        }

        $conn = Connection::create();

        $stmt = $conn->prepare(SQL::$getUser);
        $stmt->execute([$_SESSION["username"]]);
        $user = $stmt->fetch();

        $conn = null;

        if (empty($user)) {
            return null;
        }

        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["is_admin"] = in_array($user["is_admin"], [1, "1", true], true);
        $_SESSION["date_joined"] = $user["date_joined"];

        return (int) $user["user_id"];
    }

    /**
     * Return a list of posts for the given query and parameters.
     */
    public static function getAllPosts($sql, $params = [])
    {
        $conn = Connection::create();

        // Run the supplied query and collect every matching post.
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        // Read all rows at once because the feed needs the full list.
        $posts = $stmt->fetchAll();

        // Close the database connection before returning.
        $conn = null;

        return $posts;
    }

    /**
     * Return one post together with the author's username.
     */
    public static function getSinglePost($postId)
    {
        $conn = Connection::create();

        $stmt = $conn->prepare(SQL::$getSinglePost);

        // Fill the query placeholder with the requested post id.
        $stmt->execute([$postId]);
        $post = $stmt->fetch();

        $conn = null;

        return $post;
    }

    /**
        * Return every reply attached to one post.
     */
    public static function getCommentsForPost($postId)
    {
        // Load every reply for this post so the page can show the full conversation.
        $conn = Connection::create();

        $stmt = $conn->prepare(SQL::$getCommentsForPost);
        $stmt->execute([$postId]);
        $comments = $stmt->fetchAll();

        $conn = null;

        return $comments;
    }

    /**
        * Return one reply, but only if it belongs to the selected post.
     */
    public static function getSingleComment($commentId, $postId)
    {
        // Check that the selected parent reply really belongs to this post.
        $conn = Connection::create();

        $stmt = $conn->prepare(SQL::$getSingleComment);
        $stmt->execute([$commentId, $postId]);
        $comment = $stmt->fetch();

        $conn = null;

        return $comment;
    }

    /**
        * Return one reply by id.
     */
    public static function getCommentById($commentId)
    {
        $conn = Connection::create();

        $stmt = $conn->prepare(SQL::$getCommentById);
        $stmt->execute([$commentId]);
        $comment = $stmt->fetch();

        $conn = null;

        return $comment;
    }


    /**
     * Load the post preview component for each post in the list.
     */
    public static function displayAllPostPreviews($posts)
    {
        if (empty($posts)) {
            require "components/no-posts-found.php";
            return;
        }

        foreach ($posts as $post) {
            $postId = Utils::escape($post["id"]);
            $title = Utils::escape($post["title"]);
            $author = Utils::escape($post["username"]);
            $date = Utils::escape($post["date_published"]);

            // Format the stored timestamp into a human-readable date.
            date_default_timezone_set("UTC");
            $displayDate = date("l jS \of F Y", strtotime($date));

            require "components/post-preview.php";
        }
    }

    /**
        * Load the single-post component with escaped values.
     */
    public static function displaySinglePost($post)
    {
        if (empty($post)) {
            require "components/no-posts-found.php";
            return;
        }

        $postId = Utils::escape($post["post_id"]);
        $title = Utils::escape($post["title"]);
        $author = Utils::escape($post["username"]);
        $body = Utils::escape($post["body"]);
        $date = Utils::escape($post["date_published"]);

        // Reformat the publish date for display.
        date_default_timezone_set("UTC");
        $displayDate = date("l jS \of F Y", strtotime($date));

        require "components/single-post.php";
    }

    /**
        * Validate the fields used by the create and edit post forms.
     */
    public static function validatePost()
    {
        if (Utils::postValuesAreEmpty(["title", "body"])) {
            return "<p class='error'>ERROR: Please fill in all fields.</p>";
        }

        // Keep titles short enough for the database and page layout.
        if (strlen($_POST["title"]) > 128) {
            return "<p class='error'>ERROR: Title must be less than 128 characters.</p>";
        }

        return "";
    }

    /**
        * Validate the reply form before a comment is saved.
     */
    public static function validateReply()
    {
        // Reuse the same required-field check used by the other forms.
        if (Utils::postValuesAreEmpty(["replyText"])) {
            return "<p class='error'>ERROR: Please fill in all fields.</p>";
        }

        if (strlen($_POST["replyText"]) > 1000) {
            return "<p class='error'>ERROR: Reply must be less than 1000 characters.</p>";
        }

        return "";
    }

    /**
        * Validate an absence request before it is stored.
     */
    public static function validateAbsence()
    {
        if (Utils::postValuesAreEmpty(["date", "reason"])) {
            return "<p class='error'>ERROR: Please fill in all fields.</p>";
        }

        $date = $_POST["date"];
        $reason = trim($_POST["reason"]);

        if (!strtotime($date)) {
            return "<p class='error'>ERROR: Please enter a valid date.</p>";
        }

        if ($date < date("Y-m-d")) {
            return "<p class='error'>ERROR: Absence date cannot be in the past.</p>";
        }

        if (strlen($reason) > 255) {
            return "<p class='error'>ERROR: Reason must be less than 255 characters.</p>";
        }

        return "";
    }

    /**
     * Create a new post and return its id for the redirect.
     */
    public static function createPost()
    {
        $conn = Connection::create();

        // Save the post under the currently logged-in user.
        $stmt = $conn->prepare(SQL::$createPost);
        $stmt->execute([$_POST["title"], $_POST["body"], $_SESSION["user_id"]]);

        // Capture the generated id so the new post page can be opened.
        $postId = $conn->lastInsertId();

        $conn = null;

        return $postId;
    }

    /**
        * Store a new absence request for the logged-in user.
     */
    public static function createAbsence()
    {
        $userId = self::getCurrentSessionUserId();

        if ($userId === null) {
            return false;
        }

        $conn = Connection::create();

        $stmt = $conn->prepare(SQL::$createAbsence);
        $stmt->execute([
            $userId,
            $_POST["date"],
            trim($_POST["reason"])
        ]);

        $conn = null;

        return true;
    }

    /**
        * Save edited post content back to the database.
     */
    public static function updatePost($postId)
    {
        $conn = Connection::create();

        $stmt = $conn->prepare(SQL::$updatePost);
        $stmt->execute([
            $_POST["title"],
            $_POST["body"],
            $postId
        ]);

        $conn = null;
    }

    /**
        * Save a reply, optionally linking it under another reply.
     */
    public static function replyToComment($postId, $userId, $parentCommentId, $replyText)
    {
        // Save the reply and, if provided, link it to the reply it belongs under.
        $conn = Connection::create();

        $stmt = $conn->prepare(SQL::$replyToComment);
        $stmt->execute([
            $postId,
            $userId,
            $parentCommentId,
            $replyText
        ]);

        $conn = null;
    }


    /**
        * Delete one reply.
     */
    public static function deleteComment($commentId)
    {
        $conn = Connection::create();

        $stmt = $conn->prepare(SQL::$deleteComment);
        $stmt->execute([$commentId]);

        $conn = null;
    }


    /**
        * Delete one post.
     */
    public static function deletePost($postId)
    {
        $conn = Connection::create();

        $stmt = $conn->prepare(SQL::$deletePost);
        $stmt->execute([$postId]);

        $conn = null;
    }

    /**
     * Return every reply written by one user.
     */
    public static function getUserComments($userId) {
        $conn = Connection::create();

        // Load all replies for the user dashboard.
        $stmt = $conn->prepare(SQL::$getUserComments);
        $stmt->execute([$userId]);

        // Read all rows at once because the page lists them together.
        $comments = $stmt->fetchAll();

        // Close the database connection before returning.
        $conn = null;

        return $comments;
    }

    /**
     * Return every post written by one user.
     */
    public static function getUserPosts($userId) {
        $conn = Connection::create();

        // Load all posts for the user dashboard.
        $stmt = $conn->prepare(SQL::$getAllPostsFromUser);
        $stmt->execute([$userId]);

        // Read all matching posts into one array.
        $posts = $stmt->fetchAll();

        // Close the database connection before returning.
        $conn = null;

        return $posts;
    }

    /**
     * Return absence requests submitted by one user.
     */
    public static function getAbsences($userId) {
        $conn = Connection::create();

        // Load the logged-in user's absence requests.
        $stmt = $conn->prepare(SQL::$getAbsences);
        $stmt->execute([$userId]);

        // Read all rows because the page shows the full history.
        $absences = $stmt->fetchAll();

        // Close the database connection before returning.
        $conn = null;

        return $absences;
    }

    /**
     * Return all absence requests for the admin view.
     */
    public static function getAllAbsences() {
        $conn = Connection::create();

        // Load every absence so admins can review them in one list.
        $stmt = $conn->prepare(SQL::$getAllAbsences);
        $stmt->execute();
        $absences = $stmt->fetchAll();

        $conn = null;

        return $absences;
    }
}