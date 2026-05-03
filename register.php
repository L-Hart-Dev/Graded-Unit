<?php

// Start the session so the page can detect whether a user is already signed in.
session_start();

require "classes/utils.php";

// Signed-in users do not need to see the registration form again.
if (isset($_SESSION["username"])) {
    header("Location: " . Utils::getProjectFilePath() . "/index.php");
    exit;
}

$output = "";

// When the form is submitted, validate the details and try to create the account.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require "classes/user.php";

    // Return an error message if registration validation fails.
    $output = User::registerUser();

    if (!$output) {
        // Redirect after successful registration because the new user is now logged in.
        header("Location: " . Utils::getProjectFilePath() . "/user-panel.php");
        exit;
    }
}

require "classes/components.php";

Components::pageHeader("Register", ["main", $_SESSION["theme"] ?? "light"], []);

?>

<h2>Register</h2>

<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>" class="form auth-form">
    <label>Username</label>
    <input 
    type="text"
    name="username"
    value="<?php
    
    // Keep the submitted username in the form if validation fails.
    if (isset($_POST["username"])) {
        echo Utils::escape($_POST["username"]);
    }

    ?>"
>

    <label>Email address*</label>
    <input
        type="email"
        name="email"
        value="<?php

        if (isset($_POST["email"])) {
            // Keep the submitted email in the form if validation fails.
            echo Utils::escape($_POST["email"]);
        }

        ?>"
    >

    <label>Password*</label>
    <input type="password" name="passwordOne">

    <label>Password (Try again)*</label>
    <input type="password" name="passwordTwo">

    <input class="button auth-submit" type="submit" name="registerButton" value="Register account">

    <p>* &mdash; Required field</p>

    <!-- Show the registration error only when one exists. -->
     <?php if ($output) echo $output; ?>
</form>

<?php

Components::pageFooter();

?>