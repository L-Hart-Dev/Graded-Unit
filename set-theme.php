<?php
session_start();

// Only logged-in users can change their theme.
if (isset($_SESSION["user_id"]) && isset($_GET["theme"]) && in_array($_GET["theme"], ["light", "dark"])) {
    $cookie = [];
    // Preserve any other values already stored in the cookie.
    if (isset($_COOKIE[$_SESSION["user_id"]])) {
        $cookie = unserialize($_COOKIE[$_SESSION["user_id"]]);
    }

    // Overwrite the theme in both the session and the cookie.
    $cookie["theme"] = $_SESSION["theme"] = $_GET["theme"];

    // Keep the cookie for 30 days.
    setcookie(
        $_SESSION["user_id"],
        serialize($cookie),
        time() + (30 * 24 * 60 * 60),
        "/"
    );
}

// Redirect back to whatever page the link was on.
$redirect = $_SERVER["HTTP_REFERER"] ?? "index.php";
header("Location: " . $redirect);
exit;
