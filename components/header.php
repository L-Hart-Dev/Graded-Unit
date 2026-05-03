<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="js/gallery.js" defer></script>
    <script src="js/modals.js" defer></script>
    <script src="js/accordion.js" defer></script>
    <script src="js/slideshow.js" defer></script>
    <script src="js/font.js" defer></script>
    <script src="js/menu.js" defer></script>
    <title><?php if (isset($pageTitle))
        echo $pageTitle; ?></title>

    <?php
    // If a stylesheet array is supplied, create a link for each item.
    if (!empty($stylesheets)) {
        foreach ($stylesheets as $sheet) {
            echo "<link rel=\"stylesheet\" href=\"css/$sheet.css\">";
        }
    }

    // If a scripts array is supplied, create a script link for each item.
    if (!empty($scripts)) {
        foreach ($scripts as $script) {
            echo "<script src=\"js/$script.js\" defer></script>";
        }
    }
    ?>
</head>

<body>
    <div class="page-wrapper">
        <header class="page-header">
            <div id="myNav" class="overlay" aria-hidden="true">
                <!-- ... existing overlay content ... -->
                <button class="closebtn" type="button" onclick="closeNav()" aria-label="Close menu">&times;</button>
                <div class="overlay-content">
                    <a href="index.php">🏠Home</a>
                    <a href="staff.php">🧑‍💼Staff</a>
                    <a href="absence.php">📅Absence</a>
                    <a href="forum.php">💬Forum</a>
                    <a href="https://outlook.office.com/mail/">📧Mail</a>
                    <a href="transportation.php">🚌Transportation</a>
                    <a href="https://outlook.office.com/calendar/view/month">📅Calendar/Timetable</a>
                    <a href="accommodation.php">🏠Accommodation</a>
                    <a href="college-events.php">🎉College Events</a>
                    <a href="local-events.php">📍Local Events</a>
                </div>
            </div>
                <!-- This is the burger button information that allows the user to click the three bar button and open the nav menu -->
            <div class="header-bar">
                <button class="menu-toggle" type="button" onclick="toggleNav()" aria-label="Open menu"
                    aria-controls="myNav" aria-expanded="false">&#9776;</button>

                <div class="header-logo">
                    <a href="index.php">
                        <img src="images/Logo-edits1.png" alt="Dundee and Angus College logo" class="logo-image">
                    </a>
                </div>

                <h1 class="page-title"><a href="index.php">Dundee & Angus College</a></h1>

                <nav>
                    <ul class="nav-links">
                        <?php
                        /*
                            Conditional rendering of navigation links
                            depending on whether a user is logged in or not
                        */
                        if (isset($_SESSION["username"])):
                            $user = $_SESSION["username"];
                            ?>
                            <li><a href="user-panel.php">
                                    <?php echo htmlspecialchars($user, ENT_QUOTES, 'UTF-8'); ?>'s account
                                </a></li>
                            <li><a href="logout.php">Logout</a></li>
                        <?php else: ?>
                            <li><a href="login.php">Log in</a></li>
                            <li><a href="register.php">Register</a></li>
                        <?php endif; ?>
                        <?php if (isset($_SESSION["user_id"])): ?>
                            <li><a href="set-theme.php?theme=<?php echo ($_SESSION['theme'] ?? 'light') === 'light' ? 'dark' : 'light'; ?>"><?php echo ($_SESSION['theme'] ?? 'light') === 'light' ? '🌙' : '☀️'; ?></a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>

            <!-- Font size controls for desktop view -->
            <div class="font-size-controls hide-on-mobile">
                <h4 style="font-size: 20px;">Text Size</h4>
                <button type="button" name="btn2" onclick="changeSizeByBtn('15px', 'desktop-slider')">Reset</button>
                <input class="slider" type="range" min="10" max="20" id="desktop-slider" value="15" onchange="changeSizeBySlider('desktop-slider')" />
            </div>

        </header>

        <main id="font-size">