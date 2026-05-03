<?php

// Start the session so the user's saved login data can be cleared.
session_start();

require "classes/utils.php";

// Remove all values stored in the current session.
$_SESSION = [];

// End the session completely.
session_destroy();

// Send the user back to the home page after logging out.
header("Location: " . Utils::getProjectFilePath() . "/index.php");