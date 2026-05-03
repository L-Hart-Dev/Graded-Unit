<?php
session_start();
require "classes/components.php";

Components::pageHeader("College Events", ["main", $_SESSION["theme"] ?? "light"], []);
?>

<h1>Welcome to the wonky ass test page</h1>

    <div style="padding: 20px; margin: 50px;
            font-size: 20px; border: 5px solid green;" id="container" class="help">

        <p>
            A Computer Science portal for geeks.
            It contains well written, well thought
            and well explained computer ming science
            and programarticles,quizzes and practice/
            competitive programming/company interview
            questions.
        </p>
    </div>


<?php
Components::pageFooter();
?>