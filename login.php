<?php

session_start();

require "classes/utils.php";

// Signed-in users do not need to see the login form again.
if (isset($_SESSION["username"])) {
    header("Location: " . Utils::getProjectFilePath() . "/index.php");
    exit;
}

$output = "";

// When the form is submitted, try to log the user in.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require "classes/user.php";

    // Validate the username and password, then return any error message.
    $output = User::loginUser($_POST["username"], $_POST["password"]);

    if (!$output) {
        // Redirect after a successful login so the page reloads as a normal GET request.
        header("Location: " . Utils::getProjectFilePath() . "/index.php");
        exit;
    }
}

require "classes/components.php";

Components::pageHeader("Login", ["main", $_SESSION["theme"] ?? "light"], []);

?>

<h2>Login</h2>

<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>" class="form auth-form">
    <label>Username</label>
    <input type="text" name="username" value="<?php
    
    // Keep the submitted username in the form if login fails.
    if (isset($_POST["username"])) {
        echo Utils::escape($_POST["username"]);
    } 
    
    ?>">

    <label>Password</label>
    <input type="password" name="password">

    <input class="button auth-submit" type="submit" name="loginButton" value="Log in">

    <!-- Show the login error only when one exists. -->
     <?php if ($output)
        echo $output; ?>
</form>

<?php

Components::pageFooter();

?>