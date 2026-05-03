<?php
// Start the session.
session_start();

require "classes/components.php";

// Render the shared page header.
Components::pageHeader("Accommodation", ["main", $_SESSION["theme"] ?? "light"], []);
?>

<h1>Welcome to the accommodation page</h1>

<!-- Show accommodation options as repeated cards with an image, summary, and external link. -->

<div class="row" >
    <div class="column accommodation-card">
        <h2 class="accommodation-title">Keiller Court, Dundee</h2>
        <img src="images/bedroom1.png" alt="Bedroom 1 at Keiller Court" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>10, Blinshall St, Dundee, DD1 5DS, United Kingdom</h3>
        <p>Keiller Court is an excellent student accommodation that caters to the needs and preferences of students
            studying at the different universities in Dundee. This accommodation facility creates a focused environment
            for international students to pursue their higher education in Dundee.</p>
        <a href="https://amberstudent.com/places/keiller-court-2012225542727" class="nav-link">Link</a>
    </div>

    <div class="column accommodation-card">
        <h2 class="accommodation-title">Hub Students Dundee, Dundee</h2>
        <img src="images/bedroom2.png" alt="Bedroom 2 at Hub Students Dundee" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>17, Hawkhill, Dundee, DD1 5DL, United Kingdom</h3>
        <p>Hub Students Dundee is located at 17 Hawkhill, DD1 5DL, United Kingdom. This student accommodation in Dundee
            offers a variety of en-suite room options, perfect for international students who value both privacy and
            shared social spaces. If you're studying at the University of Dundee, you'll love the convenience of being
            just a 3-minute drive away. </p>
        <a href="https://amberstudent.com/places/hub-students-dundee-dundee-2504022235391" class="nav-link">Link</a>
    </div>

    <div class="column accommodation-card">
        <h2 class="accommodation-title">Peterson Hall, Dundee</h2>
        <img src="images/bedroom3.png" alt="Bedroom 3 at Peterson Hall" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>25, Roseangle, Dundee, DD1 4LS, United Kingdom</h3>
        <p>Peterson Hall Dundee address is 25, Roseangle, Dundee, DD1 4LS, United Kingdom. It offers non-en-suite,
            en-suite, and studio apartments near educational institutions. This makes commuting to your classrooms easy
            and hassle-free. Dundee International College is a 6-minute walk from here. The University of Dundee is an
            8-minute walk away from Peterson Hall Dundee.</p>
        <a href="https://amberstudent.com/places/peterson-hall-2011264941804" class="nav-link">Link</a>
    </div>
</div>

<h1></h1>

<div class="row">
    <div class="column accommodation-card">
        <h2 class="accommodation-title">iQ Parker House, Dundee</h2>
        <img src="images/bedroom4.png" alt="Bedroom 4 at iQ Parker House" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>15, Parker St, Dundee, DD1 5RW, United Kingdom</h3>
        <p>iQ Parker House accommodation is at 15 Parker St, Dundee, DD1 5RW, United Kingdom. It offers premium 1B,
            studios, and en-suite apartments for students. Abertay University is a 7-minute walk from the property. The
            University of Dundee is a 13-minute drive from here.</p>
        <a href="https://amberstudent.com/places/iq-parker-house-dundee-1811237237097" class="nav-link">Link</a>
    </div>

    <div class="column accommodation-card">
        <h2 class="accommodation-title">Lyon Street Terrace, Dundee</h2>
        <img src="images/bedroom5.png" alt="Bedroom 5 at Lyon Street Terrace" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>Lyon St, Dundee, DD4 6RE, United Kingdom</h3>
        <p>Perfectly placed at Lyon Street, Dundee, Scotland in the UK, Lyon Street Terrace, DD4 6RE, stands out as a
            prime student accommodation in Dundee, widely recognised for its comfortable living options. Offering a
            diverse range of non-ensuites and 1-bedroom flats, this property caters to different preferences and needs.
            It is strategically situated within a convenient distance from respected educational institutions, including
            the University of Dundee, Abertay University, and the University of St. Andrews.</p>
        <a href="https://amberstudent.com/places/lyon-street-terrace-dundee-2309123712972" class="nav-link">Link</a>
    </div>

    <div class="column accommodation-card">
        <h2 class="accommodation-title">Meadowside Court, Dundee</h2>
        <img src="images/bedroom6.png" alt="Bedroom 6 at Meadowside Court" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>19, Bell St, Dundee, DD1 1HP, United Kingdom</h3>
        <p>Located at 19 Meadowside Bell St, Dundee DD1 1HP, UK, Meadowside Court Dundee stands as a sought-after
            student accommodation in Dundee. Offering a selection of ensuite rooms, residents here enjoy fully furnished
            rooms accompanied by modern amenities. The property is strategically placed within easy reach of several
            notable academic institutions, including the University of Dundee, Abertay University, Dundee and Angus
            College (Dundee Kingsway Campus), and the prestigious University of St Andrews.</p>
        <a href="https://amberstudent.com/places/meadowside-court-dundee-2309123125399" class="nav-link">Link</a>
    </div>
</div>
<h1></h1>

<div class="row">
    <div class="column accommodation-card">
        <h2 class="accommodation-title">Parklands, Dundee</h2>
        <img src="images/bedroom7.png" alt="Bedroom 7 at Parklands" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>63, Brown St, Dundee, DD1 5AQ, United Kingdom</h3>
        <p>Located at 63 Brown St, Dundee, DD1 5AQ, United Kingdom, Parklands Dundee offers modern living for students
            in the heart of the city. This thoughtfully designed student accommodation in Dundee Scotland provides a mix
            of ensuite and studio rooms, perfect for those who value comfort, privacy, and convenience. Parklands Dundee
            has close access to universities like Abertay University, which is just a 5-minute drive away from Parklands
            Dundee and only a 4-minute drive from the University of Dundee. This property is an ideal accommodation in
            Dundee for students seeking to balance academics with lifestyle.</p>
        <a href="https://amberstudent.com/places/parklands-dundee-2411253143665" class="nav-link">Link</a>
    </div>

    <div class="column accommodation-card">
        <h2 class="accommodation-title">Telephone House, Dundee</h2>
        <img src="images/bedroom8.png" alt="Bedroom 8 at Telephone House" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>15, W Bell St, Dundee, DD1 1AD, United Kingdom</h3>
        <p>Among the best student accommodations in the city, Prestige Student Living Telephone House Dundee is located
            at 15 West Bell Street, Dundee, DD1 1AD, United Kingdom. This student accommodation in Dundee City Centre
            offers comfortable and well-connected living quarters for students who have come to the city to pursue their
            higher education. It is particularly suitable for those students who would like to be close to the campus
            while also enjoying the city centre lifestyle. The property is a 3-minute drive from Abertay University and
            an 11-minute drive from the University of Dundee.</p>
        <a href="https://amberstudent.com/places/telephone-house-dundee-2512048063657" class="nav-link">Link</a>
    </div>

    <div class="column accommodation-card">
        <h2 class="accommodation-title">Marketgait Apartments, Dundee</h2>
        <img src="images/bedroom9.png" alt="Bedroom 9 at Marketgait Apartments"
            class="accommodation-image modal-trigger" role="button" tabindex="0">
        <h3>2, Johnston St, Dundee, DD1 1PJ, United Kingdom</h3>
        <p>Located at Courthouse Apartments, 2 Johnston St, Dundee, DD1 1PJ, Marketgait Apartments, Dundee stands out as
            a prime choice for student accommodation in Dundee. Offering a selection of rooms students are sure to find
            an option that suits their lifestyle and preferences. This property is conveniently situated within walking
            distance of numerous esteemed educational institutions, including the University of Dundee, Abertay
            University at easily walkable distances and Dundee and Angus College (Dundee Kingsway Campus) just a couple
            of bus stops away.</p>
        <a href="https://amberstudent.com/places/marketgait-apartments-dundee-1608303546531" class="nav-link">Link</a>
    </div>
</div>
<h1></h1>

<div class="row">
    <div class="column accommodation-card">
        <h2 class="accommodation-title">Discovery Studios, Dundee</h2>
        <img src="images/bedroom10.png" alt="Bedroom 10 at Discovery Studios" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>Greenmarket, Dundee, DD1 4AJ, United Kingdom</h3>
        <p>Located at Discovery Studios Greenmarket, DD1 4AJ, UK, Discovery Studios Dundee is a premium student
            accommodation in Scotland. It provides stylish and modern studio apartment options for students. This
            student accommodation in Dundee is great for education due to its proximity to educational institutions. The
            property is close to Abertay University and the University of Dundee. This makes it a smart choice for
            students who want to be near their universities.</p>
        <a href="https://amberstudent.com/places/discovery-studios-dundee-2502207693643" class="nav-link">Link</a>
    </div>

    <div class="column accommodation-card">
        <h2 class="accommodation-title">Stanley Studios, Dundee</h2>
        <img src="images/bedroom11.png" alt="Bedroom 11 at Stanley Studios" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>56, Brown St, Dundee, DD1 5EJ, United Kingdom</h3>
        <p>Located at 56 Brown Street, DD1 5EJ, UK, Stanley Studios Dundee is a student accommodation in Dundee. With
            convenient proximity to major educational institutions, this Dundee student accommodation features studio
            apartments. Stanley Studios Dundee is close to Abertay University (3 minutes' drive away) and the University
            of Dundee (3 minutes’ drive away).</p>
        <a href="https://amberstudent.com/places/stanley-studios-dundee-2405223153988" class="nav-link">Link</a>
    </div>

    <div class="column accommodation-card">
        <h2 class="accommodation-title">East Shore, St Andrews</h2>
        <img src="images/bedroom12.png" alt="Bedroom 12 at East Shore" class="accommodation-image modal-trigger"
            role="button" tabindex="0">
        <h3>East Shore | Mezzino Student Accommodation, St Andrews, KY16 8TU, United Kingdom</h3>
        <p>East Shore St Andrews apartments are at St Andrews, KY16 8TU, United Kingdom. It brings you modern ensuite
            apartments designed for students. By living here, students get easy access to their institutions. It is a
            good off-campus St. Andrews University accommodation. It is a 5-minute drive from the property. The Dundee
            Kingsway Campus of Dundee and Angus College is a 34-minute drive away.</p>
        <a href="https://amberstudent.com/places/east-shore-st-andrews-1608303598102" class="nav-link">Link</a>
    </div>
</div>

<div id="image-modal" class="modal" aria-hidden="true">
    <button type="button" class="close" aria-label="Close image preview">&times;</button>
    <img class="modal-content" id="img01" alt="">
    <div id="caption"></div>
</div>

<?php
Components::pageFooter();

?>