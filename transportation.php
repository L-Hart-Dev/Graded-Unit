<?php
// Start the session.
session_start();

require "classes/components.php";

// Render the shared page header.
Components::pageHeader("Transportation", ["main", $_SESSION["theme"] ?? "light"], []);
?>

<h1>Welcome to the transportation page</h1>

<h1>Live Bus Departures at Your Stop</h1>
<div id="bus-info">
</div>
<!-- I will be copletely honest i'm not sure how this works at all, I found a widget link on the busmaps.com website that just let me paste this thing into the website and it worked exactly as I needed it to. -->
<iframe class="bus-map" src="https://busmaps.com/widget-directions/maps/dir///@56.538094,-3.174896,10.8z"
    frameborder="0" allowfullscreen="" scrolling="no" width="800" height="600"></iframe>
<div><a title="busmaps.com" href="https://busmaps.com">All public transport routes on busmaps.com</a></div>

<?php
Components::pageFooter();

?>

<!-- 1c060b61fd83ff85231cae00f276fd38 -->