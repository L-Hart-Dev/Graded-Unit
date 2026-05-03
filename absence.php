<?php
// Start the session before reading any logged-in user details.
session_start();

require "classes/components.php";
require "classes/utils.php";

// Only logged-in users can submit absence requests.
if (!isset($_SESSION["username"])) {
    header("Location: " . Utils::getProjectFilePath() . "/login.php");
    exit;
}
$output = "";

// Load the helper used for absence validation and database work.
require "classes/ddacollege.php";

// Refresh the session user id from the database before loading user-specific data.
$currentUserId = DdaCollege::getCurrentSessionUserId();

if ($currentUserId === null) {
  // Clear the session if the account can no longer be found.
  $_SESSION = [];
  session_destroy();

  header("Location: " . Utils::getProjectFilePath() . "/login.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check the submitted date and reason before storing the request.
    $output = DdaCollege::validateAbsence();

    if (!$output) {
    // Save the absence request for the logged-in user.
    if (!DdaCollege::createAbsence()) {
      // Clear the session if the user can no longer be resolved during save.
      $_SESSION = [];
      session_destroy();

      header("Location: " . Utils::getProjectFilePath() . "/login.php");
      exit;
    }

        // Redirect after a successful save to avoid duplicate form submissions.
        header("Location: " . Utils::getProjectFilePath() . "/absence.php?requested=1");
        exit;
    }
}

      // Load the current user's absence history for the list below the form.
$absences = DdaCollege::getAbsences($currentUserId);

      // Render the shared page header.
Components::pageHeader("Absence", ["main", $_SESSION["theme"] ?? "light"], []);
?>

<h2>Request an Absence</h2>

<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>" class="form auth-form">
  <label for="username">Name</label>
  <input type="text" id="username" value="<?php echo Utils::escape($_SESSION["username"]); ?>" readonly>

  <label for="date">Date of Absence</label>
  <input class="form-input" type="date" name="date" id="date" min="<?php echo date("Y-m-d"); ?>" value="<?php

  if (isset($_POST["date"])) {
      // Keep the submitted date in the form if validation fails.
      echo Utils::escape($_POST["date"]);
  }

  ?>">

  <label for="reason">Reason for absence</label>
  <textarea name="reason" id="reason"><?php

  if (isset($_POST["reason"])) {
      // Keep the submitted reason in the form if validation fails.
      echo Utils::escape($_POST["reason"]);
  }

  ?></textarea>

  <input type="submit" value="Submit request" class="button auth-submit">

  <?php if (isset($_GET["requested"])): ?>
    <p>Absence request sent.</p>
  <?php endif; ?>

  <?php if ($output) echo $output; ?>
</form>

<h3>Your absence requests</h3>

<?php if (empty($absences)): ?>
  <p>No absence requests sent yet.</p>
<?php else: ?>
  <!-- Show each previous absence request so the user can review what they submitted. -->
  <?php foreach ($absences as $absence): ?>
    <div class="post">
      <h3><?php echo htmlspecialchars($absence["date"]); ?></h3>
      <p><?php echo nl2br(htmlspecialchars($absence["reason"])); ?></p>
      <small>Requested on <?php echo htmlspecialchars($absence["created_at"]); ?></small>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php

Components::pageFooter();

?>