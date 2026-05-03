<?php
// Start the session.
session_start();

require "classes/components.php";

// Render the shared page header.
Components::pageHeader("Home", ["main", $_SESSION["theme"] ?? "light"], []);
?>
<!-- Simple slideshow using images of the college and computing department that changes to the following image every 3 seconds -->
<div class="slideshow-container hide-on-mobile">

    <div class="mySlides fade">
        <div class="numbertext">1 / 4</div>
        <img class="slideshow-images" src="images/College.jpg">
        <div class="text">Caption One</div>
    </div>

    <div class="mySlides fade">
        <div class="numbertext">2 / 4</div>
        <img class="slideshow-images" src="images/Academy.jpg">
        <div class="text">Caption Two</div>
    </div>

    <div class="mySlides fade">
        <div class="numbertext">3 / 4</div>
        <img class="slideshow-images" src="images/Brands.jpg">
        <div class="text">Caption Three</div>
    </div>

    <div class="mySlides fade">
        <div class="numbertext">4 / 4</div>
        <img class="slideshow-images" src="images/Classroom.jpg">
        <div class="text">Caption Four</div>
    </div>

</div>
<br>

<div style="text-align:center " class="hide-on-mobile">
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
</div>

<h1>Welcome to the homepage</h1>

<h2>Prototype Dundee and Angus College Website</h2>

<p>This is currently a potential prototype website for Dundee and Angus College. The general idea is to provide a modern, user-friendly interface for students and staff to access information and resources based of student feedback <a href="https://forms.office.com/Pages/DesignPageV2.aspx?origin=NeoPortalPage&subpage=design&id=mQQF_bgn1EKWzZGmwHUsn6IkEjEcacNPnikvkLGScc9UQzJDTUtYSTU4RzZXSUg0RkRGUjJEUFVSWC4u&analysis=true">here</a>.</p>

<?php

Components::pageFooter();

?>