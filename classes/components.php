<?php

class Components {
    /**
     * Load the shared header template and pass through the page settings.
     */
    public static function pageHeader($pageTitle, $stylesheets, $scripts) {
        require "components/header.php";
    }

    /**
     * Load the shared footer template.
     */
    public static function pageFooter() {
        require "components/footer.php";
    }

    /**
     * Load the preview card component for each post.
     */
    public static function displayAllPostPreviews($posts) {
        if (empty($posts)) {
            require "components/no-posts-found.php";
            return;
        }

        foreach ($posts as $post) {
            $postId = Utils::escape($post["post_id"]);
            $title = Utils::escape($post["title"]);
            $author = Utils::escape($post["username"]);
            $date = Utils::escape($post["date_published"]);

            // Convert the stored timestamp into a friendly date for display.
            date_default_timezone_set('UTC');
            $displayDate = date("l jS \of F Y", strtotime($date));

            require "components/post-preview.php";
        }
    }

    /**
        * Load the single-post component with escaped post data.
     */
    public static function displaySinglePost($post) {
        if (empty($post)) {
            require "components/no-single-post-found.php";
            return;
        }

        $postId = Utils::escape($post["post_id"]);
        $title = Utils::escape($post["title"]);
        $author = Utils::escape($post["username"]);
        $body = Utils::escape($post["body"]);
        $date = Utils::escape($post["date_published"]);

        // Convert the stored timestamp into a friendly date for display.
        date_default_timezone_set('UTC');
        $displayDate = date("l jS \of F Y", strtotime($date));

        require "components/single-post.php";
    }
}