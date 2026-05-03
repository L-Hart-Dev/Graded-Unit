<?php

require_once "classes/connection.php";
require_once "classes/sql.php";
require_once "classes/utils.php";

class User {
    /**
     * Check the login details and, if they are correct, store the user in the session.
     */
    public static function loginUser($username, $password)
    {
        if (Utils::postValuesAreEmpty(["username", "password"])) {
            return "<p class='error'>Please fill in all fields.</p>";
        }

        $conn = Connection::create();

        // Look up the user record for the submitted username.
        $stmt = $conn->prepare(SQL::$getUser);
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Close the database connection once the lookup is finished.
        $conn = null;

        // Stop early if the username does not exist.
        if (empty($user)) {
            return "<p class='error'>ERROR: User does not exist.</p>";
        }

        // Compare the submitted password with the hashed password from the database.
        if (!password_verify($password, $user["password"])) {
            return "<p class='error'>ERROR: Incorrect password.</p>";
        }

        // Save the important user details so later pages know who is signed in.
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["username"] = $username;
        $_SESSION["is_admin"] = in_array($user["is_admin"], [1, "1", true], true);
        $_SESSION["date_joined"] = $user["date_joined"];

        // Default to light theme, then restore the user's saved preference from their cookie.
        $_SESSION["theme"] = "light";
        if (isset($_COOKIE[$_SESSION["user_id"]])) {
            $cookie = unserialize($_COOKIE[$_SESSION["user_id"]]);
            if (isset($cookie["theme"])) {
                $_SESSION["theme"] = $cookie["theme"];
            }
        }

        return "";
    }

    /**
     * Validate the sign-up form, create the account, and log the new user in.
     */
    public static function registerUser()
    {
        if (Utils::postValuesAreEmpty(["username", "email", "passwordOne", "passwordTwo"])) {
            return "<p class='error'>ERROR: Please fill in all fields.</p>";
        }

        $errors = "";
        $username = $_POST["username"];
        $email = $_POST["email"];
        $passwordOne = $_POST["passwordOne"];
        $passwordTwo = $_POST["passwordTwo"];

        // Make sure the username is a sensible length.
        if (strlen($username) < 4 || strlen($username) > 32) {
            $errors .= "<p class='error'>ERROR: Username must be between 4 and 32 characters.</p>";
        } else {
            $conn = Connection::create();

            // Check whether someone has already claimed this username.
            $stmt = $conn->prepare(SQL::$getUser);
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            // Any matching row means the username is unavailable.
            if (!empty($user)) {
                $errors .= "<p class='error'>ERROR: Username is already taken.</p>";
            }
        }

        // Accept only properly formatted email addresses.
        $filteredEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

        if (!$filteredEmail) {
            $errors .= "<p class='error'>ERROR: Please enter a valid email address.</p>";
        }

        // Make sure the passwords match and meet the minimum length.
        if ($passwordOne !== $passwordTwo) {
            $errors .= "<p class='error'>ERROR: Passwords do not match.</p>";
        } elseif (strlen($passwordOne) < 12) {
            $errors .= "<p class='error'>ERROR: Password must be at least 12 characters long.</p>";
        }

        // Return every validation error at once so the user can fix them together.
        if ($errors) {
            return $errors;
        }

        // Hash the password before storing it so the plain text password is never saved.
        $hashedPassword = password_hash($_POST["passwordOne"], PASSWORD_BCRYPT);

        // Create the user account in the database.
        $stmt = $conn->prepare(SQL::$createUser);
        $stmt->execute([$username, $filteredEmail, $hashedPassword]);

        // Keep the new user id so the session can be created immediately.
        $insertedId = $conn->lastInsertId();

        // Close the database connection after the insert.
        $conn = null;

        // Log the new user in straight away.
        $_SESSION["user_id"] = $insertedId;
        $_SESSION["username"] = $username;
        $_SESSION["is_admin"] = false;

        date_default_timezone_set("UTC");
        $_SESSION["date_joined"] = date("l jS \of F Y", time());

        return "";
    }
}
