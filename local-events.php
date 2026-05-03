<?php
// Start the session.
session_start();

require "classes/components.php";

// Render the shared page header.
Components::pageHeader("Local Events", ["main", $_SESSION["theme"] ?? "light"], []);
?>

<h1>Welcome to the local events page</h1>

<div class="row-local" >
    <div class="columns" id="font">
        <img src="images/Border_Crossing.webp"
            alt="Border Crossings: Ten Scottish Masters of Modern Art exhibition poster" class="event-image">
        <div class="text-container">
            <h2>Border Crossings: Ten Scottish Masters of Modern Art</h2>
            <h3>Time: Saturday 2nd May 2026 10:00am</h3>
            <h4>Location: Museum of Modern Art</h4>
            <button id="myBtn1" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal1" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal1">&times;</span>
                <p class="font">This exhibition at The McManus in Dundee shines a light on ten pioneering modern
                    Scottish artists
                    whose bold visions and international acclaim have placed them among the greats of global art
                    history.</p>

                <p>These artists are Wilhelmina Barns-Graham, Robert Colquhoun, William Crozier, Alan Davie, William
                    Gear, William Johnstone, Robert MacBryde, Eduardo Paolozzi, William Scott and William Turnbull.</p>

                <p>All ten made a unique contribution to the development of modern art worldwide. All ten left their
                    home country to achieve success. All ten were immersed in international developments in art, centred
                    on London and Paris and subsequently New York.</p>

                <p>Border Crossings at The McManus pays tribute to the remarkable legacy of these artists, explores
                    their journeys and invites visitors to look at how Scotland's modern masters helped shape the art
                    scene worldwide.</p>

                <p>Opens Saturday 28th June 2025. Runs until Sunday 14th June 2026.</p>

                <p>Information published by Leisure and Culture Dundee. Free. Promoted By: Leisure and Culture Dundee
                </p>

                <button class="accordion">Dates</button>
                <div class="panel">
                    <p>Sunday 19th April 2026 12:30pm</p>
                    <p>Monday 20th April 2026 10:00am</p>
                    <p>Tuesday 21st April 2026 10:00am</p>
                    <p>Wednesday 22nd April 2026 10:00am</p>
                    <p>Thursday 23rd April 2026 10:00am</p>
                    <p>Friday 24th April 2026 10:00am</p>
                    <p>Saturday 25th April 2026 10:00am</p>
                    <p>Sunday 26th April 2026 12:30pm</p>
                    <p>Monday 27th April 2026 10:00am</p>
                    <p>Tuesday 28th April 2026 10:00am</p>
                    <p>Wednesday 29th April 2026 10:00am</p>
                    <p>Thursday 30th April 2026 10:00am</p>
                    <p>Friday 1st May 2026 10:00am</p>
                    <p>Saturday 2nd May 2026 10:00am</p>
                    <p>Sunday 3rd May 2026 12:30pm</p>
                    <p>Monday 4th May 2026 10:00am</p>
                    <p>Tuesday 5th May 2026 10:00am</p>
                    <p>Wednesday 6th May 2026 10:00am</p>
                    <p>Thursday 7th May 2026 10:00am</p>
                    <p>Friday 8th May 2026 10:00am</p>
                    <p>Saturday 9th May 2026 10:00am</p>
                    <p>Sunday 10th May 2026 12:30pm</p>
                    <p>Monday 11th May 2026 10:00am</p>
                    <p>Tuesday 12th May 2026 10:00am</p>
                    <p>Wednesday 13th May 2026 10:00am</p>
                    <p>Thursday 14th May 2026 10:00am</p>
                    <p>Friday 15th May 2026 10:00am</p>
                    <p>Saturday 16th May 2026 10:00am</p>
                    <p>Sunday 17th May 2026 12:30pm</p>
                    <p>Monday 18th May 2026 10:00am</p>
                    <p>Tuesday 19th May 2026 10:00am</p>
                    <p>Wednesday 20th May 2026 10:00am</p>
                    <p>Thursday 21st May 2026 10:00am</p>
                    <p>Friday 22nd May 2026 10:00am</p>
                    <p>Saturday 23rd May 2026 10:00am</p>
                    <p>Sunday 24th May 2026 12:30pm</p>
                    <p>Monday 25th May 2026 10:00am</p>
                    <p>Tuesday 26th May 2026 10:00am</p>
                    <p>Wednesday 27th May 2026 10:00am</p>
                    <p>Thursday 28th May 2026 10:00am</p>
                    <p>Friday 29th May 2026 10:00am</p>
                    <p>Saturday 30th May 2026 10:00am</p>
                    <p>Sunday 31st May 2026 12:30pm</p>
                    <p>Monday 1st June 2026 10:00am</p>
                    <p>Tuesday 2nd June 2026 10:00am</p>
                    <p>Wednesday 3rd June 2026 10:00am</p>
                    <p>Thursday 4th June 2026 10:00am</p>
                    <p>Friday 5th June 2026 10:00am</p>
                    <p>Saturday 6th June 2026 10:00am</p>
                    <p>Sunday 7th June 2026 12:30pm</p>
                    <p>Monday 8th June 2026 10:00am</p>
                    <p>Tuesday 9th June 2026 10:00am</p>
                    <p>Wednesday 10th June 2026 10:00am</p>
                    <p>Thursday 11th June 2026 10:00am</p>
                    <p>Friday 12th June 2026 10:00am</p>
                    <p>Saturday 13th June 2026 10:00am</p>
                    <p>Sunday 14th June 2026 12:30pm</p>
                </div>

                <button class="accordion">Contact Details</button>
                <div class="panel">
                    <p><a href="http://www.mcmanus.co.uk" target="_blank">http://www.mcmanus.co.uk</a></p>
                    <p><a
                            href="mailto:themcmanus@leisureandculturedundee.com">themcmanus@leisureandculturedundee.com</a>
                    </p>
                </div>

                <button class="accordion">Venue Details</button>
                <div class="panel">
                    <p>McManus: Dundee's Art Gallery and Museum</p>
                    <p>Albert Square</p>
                    <p>Meadowside</p>
                    <p>Dundee</p>
                    <p>DD1 1DA</p>
                    <p>01382 307200</p>
                    <p><a href="http://www.mcmanus.co.uk" target="_blank">http://www.mcmanus.co.uk</a></p>
                    <p><a
                            href="mailto:themcmanus@leisureandculturedundee.com">themcmanus@leisureandculturedundee.com</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/Catwalk.webp" alt="Catwalk: The Art of the Fashion Show exhibition poster"
            class="event-images">
        <div class="text-container">
            <h2>Catwalk: The Art of the Fashion Show</h2>
            <h3>Time: Saturday 2nd May 2026 10:00am-5:00pm</h3>
            <h4>Location: V and A</h4>
            <button id="myBtn2" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal2" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal2">&times;</span>
                <p>A UK exclusive to V&A Dundee, Catwalk: The Art of the Fashion Show charts the dramatic evolution of
                    the catwalk, from the private salons of the late 19th century to today's immersive, live-streamed
                    runway experiences.</p>

                <p>Celebrating the creativity and energy of the fashion show, Catwalk brings together landmark examples
                    from renowned houses including Alexander McQueen, Balenciaga, Chanel, Dior, Maison Margiela, Prada,
                    Paco Rabanne, Viktor & Rolf, Louis Vuitton, and Yohji Yamamoto, among others.</p>

                <p>Through a rich mix of film, photography, original garments, stage props, and archival materials, the
                    exhibition marks seminal moments from iconic runway presentations throughout the last century and
                    explores their lasting cultural impact. Join us to discover the spectacle, innovation and artistry
                    behind some of fashion's most legendary moments.</p>

                <p>Catwalk: The Art of the Fashion Show is a new exhibition by the Vitra Design Museum and V&A Dundee.
                </p>

                <p>Opening Hours
                    April to December: open daily 10am-5pm.
                    January to March: open daily 10am-5pm, except Tuesday.</p>

                <p>Information published by Leisure and Culture Dundee. Free. Promoted By: Leisure and Culture Dundee
                </p>

                <button class="accordion">Dates</button>
                <div class="panel">
                    <p>Monday 20th April 2026 10:00am</p>
                    <p>Tuesday 21st April 2026 10:00am</p>
                    <p>Wednesday 22nd April 2026 10:00am</p>
                    <p>Thursday 23rd April 2026 10:00am</p>
                    <p>Friday 24th April 2026 10:00am</p>
                    <p>Saturday 25th April 2026 10:00am</p>
                    <p>Sunday 26th April 2026 10:00am</p>
                    <p>Monday 27th April 2026 10:00am</p>
                    <p>Tuesday 28th April 2026 10:00am</p>
                    <p>Wednesday 29th April 2026 10:00am</p>
                    <p>Thursday 30th April 2026 10:00am</p>
                    <p>Friday 1st May 2026 10:00am</p>
                    <p>Saturday 2nd May 2026 10:00am</p>
                    <p>Sunday 3rd May 2026 10:00am</p>
                    <p>Monday 4th May 2026 10:00am</p>
                    <p>Tuesday 5th May 2026 10:00am</p>
                    <p>Wednesday 6th May 2026 10:00am</p>
                    <p>Thursday 7th May 2026 10:00am</p>
                    <p>Friday 8th May 2026 10:00am</p>
                    <p>Saturday 9th May 2026 10:00am</p>
                    <p>Sunday 10th May 2026 10:00am</p>
                    <p>Monday 11th May 2026 10:00am</p>
                    <p>Tuesday 12th May 2026 10:00am</p>
                    <p>Wednesday 13th May 2026 10:00am</p>
                    <p>Thursday 14th May 2026 10:00am</p>
                    <p>Friday 15th May 2026 10:00am</p>
                    <p>Saturday 16th May 2026 10:00am</p>
                    <p>Sunday 17th May 2026 10:00am</p>
                    <p>Monday 18th May 2026 10:00am</p>
                    <p>Tuesday 19th May 2026 10:00am</p>
                    <p>Wednesday 20th May 2026 10:00am</p>
                    <p>Thursday 21st May 2026 10:00am</p>
                    <p>Friday 22nd May 2026 10:00am</p>
                    <p>Saturday 23rd May 2026 10:00am</p>
                    <p>Sunday 24th May 2026 10:00am</p>
                    <p>Monday 25th May 2026 10:00am</p>
                    <p>Tuesday 26th May 2026 10:00am</p>
                    <p>Wednesday 27th May 2026 10:00am</p>
                    <p>Thursday 28th May 2026 10:00am</p>
                    <p>Friday 29th May 2026 10:00am</p>
                    <p>Saturday 30th May 2026 10:00am</p>
                    <p>Sunday 31st May 2026 10:00am</p>
                    <p>Monday 1st June 2026 10:00am</p>
                    <p>Tuesday 2nd June 2026 10:00am</p>
                    <p>Wednesday 3rd June 2026 10:00am</p>
                    <p>Thursday 4th June 2026 10:00am</p>
                    <p>Friday 5th June 2026 10:00am</p>
                    <p>Saturday 6th June 2026 10:00am</p>
                    <p>Sunday 7th June 2026 10:00am</p>
                    <p>Monday 8th June 2026 10:00am</p>
                    <p>Tuesday 9th June 2026 10:00am</p>
                    <p>Wednesday 10th June 2026 10:00am</p>
                    <p>Thursday 11th June 2026 10:00am</p>
                    <p>Friday 12th June 2026 10:00am</p>
                    <p>Saturday 13th June 2026 10:00am</p>
                    <p>Sunday 14th June 2026 10:00am</p>
                    <p>Monday 15th June 2026 10:00am</p>
                    <p>Tuesday 16th June 2026 10:00am</p>
                    <p>Wednesday 17th June 2026 10:00am</p>
                    <p>Thursday 18th June 2026 10:00am</p>
                    <p>Friday 19th June 2026 10:00am</p>
                    <p>Saturday 20th June 2026 10:00am</p>
                    <p>Sunday 21st June 2026 10:00am</p>
                    <p>Monday 22nd June 2026 10:00am</p>
                    <p>Tuesday 23rd June 2026 10:00am</p>
                    <p>Wednesday 24th June 2026 10:00am</p>
                    <p>Thursday 25th June 2026 10:00am</p>
                    <p>Friday 26th June 2026 10:00am</p>
                    <p>Saturday 27th June 2026 10:00am</p>
                    <p>Sunday 28th June 2026 10:00am</p>
                    <p>Monday 29th June 2026 10:00am</p>
                    <p>Tuesday 30th June 2026 10:00am</p>
                    <p>Wednesday 1st July 2026 10:00am</p>
                    <p>Thursday 2nd July 2026 10:00am</p>
                    <p>Friday 3rd July 2026 10:00am</p>
                    <p>Saturday 4th July 2026 10:00am</p>
                    <p>Sunday 5th July 2026 10:00am</p>
                    <p>Monday 6th July 2026 10:00am</p>
                    <p>Tuesday 7th July 2026 10:00am</p>
                    <p>Wednesday 8th July 2026 10:00am</p>
                    <p>Thursday 9th July 2026 10:00am</p>
                    <p>Friday 10th July 2026 10:00am</p>
                    <p>Saturday 11th July 2026 10:00am</p>
                    <p>Sunday 12th July 2026 10:00am</p>
                    <p>Monday 13th July 2026 10:00am</p>
                    <p>Tuesday 14th July 2026 10:00am</p>
                    <p>Wednesday 15th July 2026 10:00am</p>
                    <p>Thursday 16th July 2026 10:00am</p>
                    <p>Friday 17th July 2026 10:00am</p>
                    <p>Saturday 18th July 2026 10:00am</p>
                    <p>Sunday 19th July 2026 10:00am</p>
                    <p>Monday 20th July 2026 10:00am</p>
                    <p>Tuesday 21st July 2026 10:00am</p>
                    <p>Wednesday 22nd July 2026 10:00am</p>
                    <p>Thursday 23rd July 2026 10:00am</p>
                    <p>Friday 24th July 2026 10:00am</p>
                    <p>Saturday 25th July 2026 10:00am</p>
                    <p>Sunday 26th July 2026 10:00am</p>
                    <p>Monday 27th July 2026 10:00am</p>
                    <p>Tuesday 28th July 2026 10:00am</p>
                    <p>Wednesday 29th July 2026 10:00am</p>
                    <p>Thursday 30th July 2026 10:00am</p>
                    <p>Friday 31st July 2026 10:00am</p>
                    <p>Saturday 1st August 2026 10:00am</p>
                    <p>Sunday 2nd August 2026 10:00am</p>
                    <p>Monday 3rd August 2026 10:00am</p>
                    <p>Tuesday 4th August 2026 10:00am</p>
                    <p>Wednesday 5th August 2026 10:00am</p>
                    <p>Thursday 6th August 2026 10:00am</p>
                    <p>Friday 7th August 2026 10:00am</p>
                    <p>Saturday 8th August 2026 10:00am</p>
                    <p>Sunday 9th August 2026 10:00am</p>
                    <p>Monday 10th August 2026 10:00am</p>
                    <p>Tuesday 11th August 2026 10:00am</p>
                    <p>Wednesday 12th August 2026 10:00am</p>
                    <p>Thursday 13th August 2026 10:00am</p>
                    <p>Friday 14th August 2026 10:00am</p>
                    <p>Saturday 15th August 2026 10:00am</p>
                    <p>Sunday 16th August 2026 10:00am</p>
                    <p>Monday 17th August 2026 10:00am</p>
                    <p>Tuesday 18th August 2026 10:00am</p>
                    <p>Wednesday 19th August 2026 10:00am</p>
                    <p>Thursday 20th August 2026 10:00am</p>
                    <p>Friday 21st August 2026 10:00am</p>
                    <p>Saturday 22nd August 2026 10:00am</p>
                    <p>Sunday 23rd August 2026 10:00am</p>
                    <p>Monday 24th August 2026 10:00am</p>
                    <p>Tuesday 25th August 2026 10:00am</p>
                    <p>Wednesday 26th August 2026 10:00am</p>
                    <p>Thursday 27th August 2026 10:00am</p>
                    <p>Friday 28th August 2026 10:00am</p>
                    <p>Saturday 29th August 2026 10:00am</p>
                    <p>Sunday 30th August 2026 10:00am</p>
                    <p>Monday 31st August 2026 10:00am</p>
                    <p>Tuesday 1st September 2026 10:00am</p>
                    <p>Wednesday 2nd September 2026 10:00am</p>
                    <p>Thursday 3rd September 2026 10:00am</p>
                    <p>Friday 4th September 2026 10:00am</p>
                    <p>Saturday 5th September 2026 10:00am</p>
                    <p>Sunday 6th September 2026 10:00am</p>
                    <p>Monday 7th September 2026 10:00am</p>
                    <p>Tuesday 8th September 2026 10:00am</p>
                    <p>Wednesday 9th September 2026 10:00am</p>
                    <p>Thursday 10th September 2026 10:00am</p>
                    <p>Friday 11th September 2026 10:00am</p>
                    <p>Saturday 12th September 2026 10:00am</p>
                    <p>Sunday 13th September 2026 10:00am</p>
                    <p>Monday 14th September 2026 10:00am</p>
                    <p>Tuesday 15th September 2026 10:00am</p>
                    <p>Wednesday 16th September 2026 10:00am</p>
                    <p>Thursday 17th September 2026 10:00am</p>
                    <p>Friday 18th September 2026 10:00am</p>
                    <p>Saturday 19th September 2026 10:00am</p>
                    <p>Sunday 20th September 2026 10:00am</p>
                    <p>Monday 21st September 2026 10:00am</p>
                    <p>Tuesday 22nd September 2026 10:00am</p>
                    <p>Wednesday 23rd September 2026 10:00am</p>
                    <p>Thursday 24th September 2026 10:00am</p>
                    <p>Friday 25th September 2026 10:00am</p>
                    <p>Saturday 26th September 2026 10:00am</p>
                    <p>Sunday 27th September 2026 10:00am</p>
                    <p>Monday 28th September 2026 10:00am</p>
                    <p>Tuesday 29th September 2026 10:00am</p>
                    <p>Wednesday 30th September 2026 10:00am</p>
                    <p>Thursday 1st October 2026 10:00am</p>
                    <p>Friday 2nd October 2026 10:00am</p>
                    <p>Saturday 3rd October 2026 10:00am</p>
                    <p>Sunday 4th October 2026 10:00am</p>
                    <p>Monday 5th October 2026 10:00am</p>
                    <p>Tuesday 6th October 2026 10:00am</p>
                    <p>Wednesday 7th October 2026 10:00am</p>
                    <p>Thursday 8th October 2026 10:00am</p>
                    <p>Friday 9th October 2026 10:00am</p>
                    <p>Saturday 10th October 2026 10:00am</p>
                    <p>Sunday 11th October 2026 10:00am</p>
                    <p>Monday 12th October 2026 10:00am</p>
                    <p>Tuesday 13th October 2026 10:00am</p>
                    <p>Wednesday 14th October 2026 10:00am</p>
                    <p>Thursday 15th October 2026 10:00am</p>
                    <p>Friday 16th October 2026 10:00am</p>
                    <p>Saturday 17th October 2026 10:00am</p>
                    <p>Sunday 18th October 2026 10:00am</p>
                    <p>Monday 19th October 2026 10:00am</p>
                    <p>Tuesday 20th October 2026 10:00am</p>
                    <p>Wednesday 21st October 2026 10:00am</p>
                    <p>Thursday 22nd October 2026 10:00am</p>
                    <p>Friday 23rd October 2026 10:00am</p>
                    <p>Saturday 24th October 2026 10:00am</p>
                    <p>Sunday 25th October 2026 10:00am</p>
                    <p>Monday 26th October 2026 10:00am</p>
                    <p>Tuesday 27th October 2026 10:00am</p>
                    <p>Wednesday 28th October 2026 10:00am</p>
                    <p>Thursday 29th October 2026 10:00am</p>
                    <p>Friday 30th October 2026 10:00am</p>
                    <p>Saturday 31st October 2026 10:00am</p>
                    <p>Sunday 1st November 2026 10:00am</p>
                    <p>Monday 2nd November 2026 10:00am</p>
                    <p>Tuesday 3rd November 2026 10:00am</p>
                    <p>Wednesday 4th November 2026 10:00am</p>
                    <p>Thursday 5th November 2026 10:00am</p>
                    <p>Friday 6th November 2026 10:00am</p>
                    <p>Saturday 7th November 2026 10:00am</p>
                    <p>Sunday 8th November 2026 10:00am</p>
                    <p>Monday 9th November 2026 10:00am</p>
                    <p>Tuesday 10th November 2026 10:00am</p>
                    <p>Wednesday 11th November 2026 10:00am</p>
                    <p>Thursday 12th November 2026 10:00am</p>
                    <p>Friday 13th November 2026 10:00am</p>
                    <p>Saturday 14th November 2026 10:00am</p>
                    <p>Sunday 15th November 2026 10:00am</p>
                    <p>Monday 16th November 2026 10:00am</p>
                    <p>Tuesday 17th November 2026 10:00am</p>
                    <p>Wednesday 18th November 2026 10:00am</p>
                    <p>Thursday 19th November 2026 10:00am</p>
                    <p>Friday 20th November 2026 10:00am</p>
                    <p>Saturday 21st November 2026 10:00am</p>
                    <p>Sunday 22nd November 2026 10:00am</p>
                    <p>Monday 23rd November 2026 10:00am</p>
                    <p>Tuesday 24th November 2026 10:00am</p>
                    <p>Wednesday 25th November 2026 10:00am</p>
                    <p>Thursday 26th November 2026 10:00am</p>
                    <p>Friday 27th November 2026 10:00am</p>
                    <p>Saturday 28th November 2026 10:00am</p>
                    <p>Sunday 29th November 2026 10:00am</p>
                    <p>Monday 30th November 2026 10:00am</p>
                    <p>Tuesday 1st December 2026 10:00am</p>
                    <p>Wednesday 2nd December 2026 10:00am</p>
                    <p>Thursday 3rd December 2026 10:00am</p>
                    <p>Friday 4th December 2026 10:00am</p>
                    <p>Saturday 5th December 2026 10:00am</p>
                    <p>Sunday 6th December 2026 10:00am</p>
                    <p>Monday 7th December 2026 10:00am</p>
                    <p>Tuesday 8th December 2026 10:00am</p>
                    <p>Wednesday 9th December 2026 10:00am</p>
                    <p>Thursday 10th December 2026 10:00am</p>
                    <p>Friday 11th December 2026 10:00am</p>
                    <p>Saturday 12th December 2026 10:00am</p>
                    <p>Sunday 13th December 2026 10:00am</p>
                    <p>Monday 14th December 2026 10:00am</p>
                    <p>Tuesday 15th December 2026 10:00am</p>
                    <p>Wednesday 16th December 2026 10:00am</p>
                    <p>Thursday 17th December 2026 10:00am</p>
                    <p>Friday 18th December 2026 10:00am</p>
                    <p>Saturday 19th December 2026 10:00am</p>
                    <p>Sunday 20th December 2026 10:00am</p>
                    <p>Monday 21st December 2026 10:00am</p>
                    <p>Tuesday 22nd December 2026 10:00am</p>
                    <p>Wednesday 23rd December 2026 10:00am</p>
                    <p>Sunday 27th December 2026 10:00am</p>
                    <p>Monday 28th December 2026 10:00am</p>
                    <p>Tuesday 29th December 2026 10:00am</p>
                    <p>Wednesday 30th December 2026 10:00am</p>
                    <p>Thursday 31st December 2026 10:00am</p>
                    <p>Wednesday 6th January 2027 10:00am</p>
                    <p>Thursday 7th January 2027 10:00am</p>
                    <p>Friday 8th January 2027 10:00am</p>
                    <p>Saturday 9th January 2027 10:00am</p>
                    <p>Sunday 10th January 2027 10:00am</p>
                    <p>Monday 11th January 2027 10:00am</p>
                    <p>Wednesday 13th January 2027 10:00am</p>
                    <p>Thursday 14th January 2027 10:00am</p>
                    <p>Friday 15th January 2027 10:00am</p>
                    <p>Saturday 16th January 2027 10:00am</p>
                    <p>Sunday 17th January 2027 10:00am</p>
                </div>

                <button class="accordion">Contact Details</button>
                <div class="panel">
                    <p>V&A Dundee</p>
                    <p>01382 411 611</p>
                    <p><a href="http://www.vam.ac.uk/dundee/whatson/exhibitions/catwalk-the-art-of-the-fashion-show"
                            target="_blank">http://www.vam.ac.uk/dundee/whatson/exhibitions/catwalk-the-art-of-the-fashion-show</a>
                    </p>
                </div>

                <button class="accordion">Venue Details</button>
                <div class="panel">
                    <p>V and A</p>
                    <p>1 Riverside Esplanade</p>
                    <p>Dundee</p>
                    <p>DD1 4EZ</p>
                    <p><a href="http://www.vam.ac.uk/dundee" target="_blank">http://www.vam.ac.uk/dundee</a></p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/Curtain_Call.webp" alt="Curtain Call: Costumes from Stage and Screen exhibition poster"
            class="event-images">
        <div class="text-container">
            <h2>Curtain Call: Costumes from Stage and Screen</h2>
            <h3>Time: Saturday 2nd May 2026 10:00am</h3>
            <h4>Location: McManus: Dundee's Art Gallery and Museum</h4>
            <button id="myBtn3" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal3" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal3">&times;</span>
                <p>The McManus: Dundee's Art Gallery and Museum is delighted to present Curtain call: Costumes from
                    Stage and Screen, a striking new exhibition that celebrates the creative power and global influence
                    of costume designers who hail from or were inspired by Dundee.</p>

                <p>Featuring work by acclaimed designers such as Jane Petrie, Ros Little and Alex Reid, and creatives
                    who have collaborated with Dundee REP and Scottish Dance Theatre. This exhibition showcases costumes
                    from major film, television, theatre and opera productions, the exhibition highlights Dundee's
                    powerful role on the global stage of design.</p>

                <p>On display are iconic pieces including the gown worn by Claire Foy in The Crown, the dress worn by
                    Claire Danes in The Essex Serpent, and Meryl Streep's costume as Emmeline Pankhurst in Suffragette.
                    Alongside pieces from theatrical giants such as the Royal Shakespeare Company and the Scottish
                    Opera.</p>

                <p>More than a visual spectacle, the Curtain Call is designed to engage visitors of all ages and to
                    spark interest in creative careers among young people in Dundee. By weaving together, the city's
                    local talent and international collaborations. Curtain Call underlines how this Scottish city has
                    left an indelible mark on costume design worldwide.</p>

                <p>Monday to Saturday: 10am-5pm, Sunday: 12.30-4.30pm,
                    last entry is 15 minutes before gallery closing time.
                    Running from Saturday 7th February 2025 until Sunday 15th November 2026.</p>

                <p>Information published by Leisure and Culture Dundee. Free. Promoted By: Leisure and Culture Dundee
                </p>

                <button class="accordion">Dates</button>
                <div class="panel">
                    <p>Sunday 19th April 2026 12:30pm</p>
                    <p>Monday 20th April 2026 10:00am</p>
                    <p>Tuesday 21st April 2026 10:00am</p>
                    <p>Wednesday 22nd April 2026 10:00am</p>
                    <p>Thursday 23rd April 2026 10:00am</p>
                    <p>Friday 24th April 2026 10:00am</p>
                    <p>Saturday 25th April 2026 10:00am</p>
                    <p>Sunday 26th April 2026 12:30pm</p>
                    <p>Monday 27th April 2026 10:00am</p>
                    <p>Tuesday 28th April 2026 10:00am</p>
                    <p>Wednesday 29th April 2026 10:00am</p>
                    <p>Thursday 30th April 2026 10:00am</p>
                    <p>Friday 1st May 2026 10:00am</p>
                    <p>Saturday 2nd May 2026 10:00am</p>
                    <p>Sunday 3rd May 2026 12:30pm</p>
                    <p>Monday 4th May 2026 10:00am</p>
                    <p>Tuesday 5th May 2026 10:00am</p>
                    <p>Wednesday 6th May 2026 10:00am</p>
                    <p>Thursday 7th May 2026 10:00am</p>
                    <p>Friday 8th May 2026 10:00am</p>
                    <p>Saturday 9th May 2026 10:00am</p>
                    <p>Sunday 10th May 2026 12:30pm</p>
                    <p>Monday 11th May 2026 10:00am</p>
                    <p>Tuesday 12th May 2026 10:00am</p>
                    <p>Wednesday 13th May 2026 10:00am</p>
                    <p>Thursday 14th May 2026 10:00am</p>
                    <p>Friday 15th May 2026 10:00am</p>
                    <p>Saturday 16th May 2026 10:00am</p>
                    <p>Sunday 17th May 2026 12:30pm</p>
                    <p>Monday 18th May 2026 10:00am</p>
                    <p>Tuesday 19th May 2026 10:00am</p>
                    <p>Wednesday 20th May 2026 10:00am</p>
                    <p>Thursday 21st May 2026 10:00am</p>
                    <p>Friday 22nd May 2026 10:00am</p>
                    <p>Saturday 23rd May 2026 10:00am</p>
                    <p>Sunday 24th May 2026 12:30pm</p>
                    <p>Monday 25th May 2026 10:00am</p>
                    <p>Tuesday 26th May 2026 10:00am</p>
                    <p>Wednesday 27th May 2026 10:00am</p>
                    <p>Thursday 28th May 2026 10:00am</p>
                    <p>Friday 29th May 2026 10:00am</p>
                    <p>Saturday 30th May 2026 10:00am</p>
                    <p>Sunday 31st May 2026 12:30pm</p>
                    <p>Monday 1st June 2026 10:00am</p>
                    <p>Tuesday 2nd June 2026 10:00am</p>
                    <p>Wednesday 3rd June 2026 10:00am</p>
                    <p>Thursday 4th June 2026 10:00am</p>
                    <p>Friday 5th June 2026 10:00am</p>
                    <p>Saturday 6th June 2026 10:00am</p>
                    <p>Sunday 7th June 2026 12:30pm</p>
                    <p>Monday 8th June 2026 10:00am</p>
                    <p>Tuesday 9th June 2026 10:00am</p>
                    <p>Wednesday 10th June 2026 10:00am</p>
                    <p>Thursday 11th June 2026 10:00am</p>
                    <p>Friday 12th June 2026 10:00am</p>
                    <p>Saturday 13th June 2026 10:00am</p>
                    <p>Sunday 14th June 2026 12:30pm</p>
                    <p>Monday 15th June 2026 10:00am</p>
                    <p>Tuesday 16th June 2026 10:00am</p>
                    <p>Wednesday 17th June 2026 10:00am</p>
                    <p>Thursday 18th June 2026 10:00am</p>
                    <p>Friday 19th June 2026 10:00am</p>
                    <p>Saturday 20th June 2026 10:00am</p>
                    <p>Sunday 21st June 2026 12:30pm</p>
                    <p>Monday 22nd June 2026 10:00am</p>
                    <p>Tuesday 23rd June 2026 10:00am</p>
                    <p>Wednesday 24th June 2026 10:00am</p>
                    <p>Thursday 25th June 2026 10:00am</p>
                    <p>Friday 26th June 2026 10:00am</p>
                    <p>Saturday 27th June 2026 10:00am</p>
                    <p>Sunday 28th June 2026 12:30pm</p>
                    <p>Monday 29th June 2026 10:00am</p>
                    <p>Tuesday 30th June 2026 10:00am</p>
                    <p>Wednesday 1st July 2026 10:00am</p>
                    <p>Thursday 2nd July 2026 10:00am</p>
                    <p>Friday 3rd July 2026 10:00am</p>
                    <p>Saturday 4th July 2026 10:00am</p>
                    <p>Sunday 5th July 2026 12:30pm</p>
                    <p>Monday 6th July 2026 10:00am</p>
                    <p>Tuesday 7th July 2026 10:00am</p>
                    <p>Wednesday 8th July 2026 10:00am</p>
                    <p>Thursday 9th July 2026 10:00am</p>
                    <p>Friday 10th July 2026 10:00am</p>
                    <p>Saturday 11th July 2026 10:00am</p>
                    <p>Sunday 12th July 2026 12:30pm</p>
                    <p>Monday 13th July 2026 10:00am</p>
                    <p>Tuesday 14th July 2026 10:00am</p>
                    <p>Wednesday 15th July 2026 10:00am</p>
                    <p>Thursday 16th July 2026 10:00am</p>
                    <p>Friday 17th July 2026 10:00am</p>
                    <p>Saturday 18th July 2026 10:00am</p>
                    <p>Sunday 19th July 2026 12:30pm</p>
                    <p>Monday 20th July 2026 10:00am</p>
                    <p>Tuesday 21st July 2026 10:00am</p>
                    <p>Wednesday 22nd July 2026 10:00am</p>
                    <p>Thursday 23rd July 2026 10:00am</p>
                    <p>Friday 24th July 2026 10:00am</p>
                    <p>Saturday 25th July 2026 10:00am</p>
                    <p>Sunday 26th July 2026 12:30pm</p>
                    <p>Monday 27th July 2026 10:00am</p>
                    <p>Tuesday 28th July 2026 10:00am</p>
                    <p>Wednesday 29th July 2026 10:00am</p>
                    <p>Thursday 30th July 2026 10:00am</p>
                    <p>Friday 31st July 2026 10:00am</p>
                    <p>Saturday 1st August 2026 10:00am</p>
                    <p>Sunday 2nd August 2026 12:30pm</p>
                    <p>Monday 3rd August 2026 10:00am</p>
                    <p>Tuesday 4th August 2026 10:00am</p>
                    <p>Wednesday 5th August 2026 10:00am</p>
                    <p>Thursday 6th August 2026 10:00am</p>
                    <p>Friday 7th August 2026 10:00am</p>
                    <p>Saturday 8th August 2026 10:00am</p>
                    <p>Sunday 9th August 2026 12:30pm</p>
                    <p>Monday 10th August 2026 10:00am</p>
                    <p>Tuesday 11th August 2026 10:00am</p>
                    <p>Wednesday 12th August 2026 10:00am</p>
                    <p>Thursday 13th August 2026 10:00am</p>
                    <p>Friday 14th August 2026 10:00am</p>
                    <p>Saturday 15th August 2026 10:00am</p>
                    <p>Sunday 16th August 2026 12:30pm</p>
                    <p>Monday 17th August 2026 10:00am</p>
                    <p>Tuesday 18th August 2026 10:00am</p>
                    <p>Wednesday 19th August 2026 10:00am</p>
                    <p>Thursday 20th August 2026 10:00am</p>
                    <p>Friday 21st August 2026 10:00am</p>
                    <p>Saturday 22nd August 2026 10:00am</p>
                    <p>Sunday 23rd August 2026 12:30pm</p>
                    <p>Monday 24th August 2026 10:00am</p>
                    <p>Tuesday 25th August 2026 10:00am</p>
                    <p>Wednesday 26th August 2026 10:00am</p>
                    <p>Thursday 27th August 2026 10:00am</p>
                    <p>Friday 28th August 2026 10:00am</p>
                    <p>Saturday 29th August 2026 10:00am</p>
                    <p>Sunday 30th August 2026 12:30pm</p>
                    <p>Monday 31st August 2026 10:00am</p>
                    <p>Tuesday 1st September 2026 10:00am</p>
                    <p>Wednesday 2nd September 2026 10:00am</p>
                    <p>Thursday 3rd September 2026 10:00am</p>
                    <p>Friday 4th September 2026 10:00am</p>
                    <p>Saturday 5th September 2026 10:00am</p>
                    <p>Sunday 6th September 2026 12:30pm</p>
                    <p>Monday 7th September 2026 10:00am</p>
                    <p>Tuesday 8th September 2026 10:00am</p>
                    <p>Wednesday 9th September 2026 10:00am</p>
                    <p>Thursday 10th September 2026 10:00am</p>
                    <p>Friday 11th September 2026 10:00am</p>
                    <p>Saturday 12th September 2026 10:00am</p>
                    <p>Sunday 13th September 2026 12:30pm</p>
                    <p>Monday 14th September 2026 10:00am</p>
                    <p>Tuesday 15th September 2026 10:00am</p>
                    <p>Wednesday 16th September 2026 10:00am</p>
                    <p>Thursday 17th September 2026 10:00am</p>
                    <p>Friday 18th September 2026 10:00am</p>
                    <p>Saturday 19th September 2026 10:00am</p>
                    <p>Sunday 20th September 2026 12:30pm</p>
                    <p>Monday 21st September 2026 10:00am</p>
                    <p>Tuesday 22nd September 2026 10:00am</p>
                    <p>Wednesday 23rd September 2026 10:00am</p>
                    <p>Thursday 24th September 2026 10:00am</p>
                    <p>Friday 25th September 2026 10:00am</p>
                    <p>Saturday 26th September 2026 10:00am</p>
                    <p>Sunday 27th September 2026 12:30pm</p>
                    <p>Monday 28th September 2026 10:00am</p>
                    <p>Tuesday 29th September 2026 10:00am</p>
                    <p>Wednesday 30th September 2026 10:00am</p>
                    <p>Thursday 1st October 2026 10:00am</p>
                    <p>Friday 2nd October 2026 10:00am</p>
                    <p>Saturday 3rd October 2026 10:00am</p>
                    <p>Sunday 4th October 2026 12:30pm</p>
                    <p>Monday 5th October 2026 10:00am</p>
                    <p>Tuesday 6th October 2026 10:00am</p>
                    <p>Wednesday 7th October 2026 10:00am</p>
                    <p>Thursday 8th October 2026 10:00am</p>
                    <p>Friday 9th October 2026 10:00am</p>
                    <p>Saturday 10th October 2026 10:00am</p>
                    <p>Sunday 11th October 2026 12:30pm</p>
                    <p>Monday 12th October 2026 10:00am</p>
                    <p>Tuesday 13th October 2026 10:00am</p>
                    <p>Wednesday 14th October 2026 10:00am</p>
                    <p>Thursday 15th October 2026 10:00am</p>
                    <p>Friday 16th October 2026 10:00am</p>
                    <p>Saturday 17th October 2026 10:00am</p>
                    <p>Sunday 18th October 2026 12:30pm</p>
                    <p>Monday 19th October 2026 10:00am</p>
                    <p>Tuesday 20th October 2026 10:00am</p>
                    <p>Wednesday 21st October 2026 10:00am</p>
                    <p>Thursday 22nd October 2026 10:00am</p>
                    <p>Friday 23rd October 2026 10:00am</p>
                    <p>Saturday 24th October 2026 10:00am</p>
                    <p>Sunday 25th October 2026 12:30pm</p>
                    <p>Monday 26th October 2026 10:00am</p>
                    <p>Tuesday 27th October 2026 10:00am</p>
                    <p>Wednesday 28th October 2026 10:00am</p>
                    <p>Thursday 29th October 2026 10:00am</p>
                    <p>Friday 30th October 2026 10:00am</p>
                    <p>Saturday 31st October 2026 10:00am</p>
                    <p>Sunday 1st November 2026 12:30pm</p>
                    <p>Monday 2nd November 2026 10:00am</p>
                    <p>Tuesday 3rd November 2026 10:00am</p>
                    <p>Wednesday 4th November 2026 10:00am</p>
                    <p>Thursday 5th November 2026 10:00am</p>
                    <p>Friday 6th November 2026 10:00am</p>
                    <p>Saturday 7th November 2026 10:00am</p>
                    <p>Sunday 8th November 2026 12:30pm</p>
                    <p>Monday 9th November 2026 10:00am</p>
                    <p>Tuesday 10th November 2026 10:00am</p>
                    <p>Wednesday 11th November 2026 10:00am</p>
                    <p>Thursday 12th November 2026 10:00am</p>
                    <p>Friday 13th November 2026 10:00am</p>
                    <p>Saturday 14th November 2026 10:00am</p>
                    <p>Sunday 15th November 2026 12:30pm</p>
                </div>

                <button class="accordion">Contact Details</button>
                <div class="panel">
                    <p>McManus: Dundee's Art Gallery and Museum</p>
                    <p>01382 307200</p>
                    <p><a href="http://www.mcmanus.co.uk/news/curtain-call-costumes-stage-and-screen"
                            target="_blank">http://www.mcmanus.co.uk/news/curtain-call-costumes-stage-and-screen</a></p>
                    <p><a
                            href="mailto:themcmanus@leisureandculturedundee.com">themcmanus@leisureandculturedundee.com</a>
                    </p>
                </div>

                <button class="accordion">Venue Details</button>
                <div class="panel">
                    <p>McManus: Dundee's Art Gallery and Museum</p>
                    <p>Albert Square</p>
                    <p>Meadowside</p>
                    <p>Dundee</p>
                    <p>DD1 1DA</p>
                    <p>01382 307200</p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/100_Years_RRS_Discovery.webp" alt="100 Years of RRS Discovery exhibition poster"
            class="event-images">
        <div class="text-container">
            <h2>Exhibition: 100 Years of RRS Discovery</h2>
            <h3>Time: Saturday 2nd May 2026 10:00am</h3>
            <h4>Location: Royal Research Ship Discovery</h4>
            <button id="myBtn4" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal4" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal4">&times;</span>
                <p>100 years ago, RRS Discovery was designated the UK's first Royal Research Ship. This was a pivotal
                    moment in the history of marine science and launched a legacy of global oceanographic exploration
                    that continues today.</p>

                <p>To commemorate this milestone, curators from the National Oceanography Centre's Discovery Collections
                    and the University of Southampton's National Oceanographic Library have collaborated with the Dundee
                    Heritage Trust and the Marine Biological Association to develop a special exhibition entitled 100
                    Years of RRS Discovery exploring the evolution of ocean research over the past century.
                </p>

                <p>From exploring the changing design and purpose of research ships to considering new questions
                    driving oceanographic research, this exhibition invites you to dive into the history of the
                    Discovery Investigations, and the four Royal Research Ships that have held the Discovery name in the
                    last one hundred years.</p>

                <p>Come and explore the exciting history of the Discovery Investigations, discover the wide range of
                    roles involved in making ocean exploration possible, and get a glimpse into what life is really like
                    aboard a scientific expedition.</p>

                <p>Information published by Leisure and Culture Dundee. Free. Promoted By: Leisure and Culture Dundee
                </p>

                <button class="accordion">Dates</button>
                <div class="panel">
                    <p>Sunday 19th April 2026 12:30pm</p>
                    <p>Monday 20th April 2026 10:00am</p>
                    <p>Tuesday 21st April 2026 10:00am</p>
                    <p>Wednesday 22nd April 2026 10:00am</p>
                    <p>Thursday 23rd April 2026 10:00am</p>
                    <p>Friday 24th April 2026 10:00am</p>
                    <p>Saturday 25th April 2026 10:00am</p>
                    <p>Sunday 26th April 2026 12:30pm</p>
                    <p>Monday 27th April 2026 10:00am</p>
                    <p>Tuesday 28th April 2026 10:00am</p>
                    <p>Wednesday 29th April 2026 10:00am</p>
                    <p>Thursday 30th April 2026 10:00am</p>
                    <p>Friday 1st May 2026 10:00am</p>
                    <p>Saturday 2nd May 2026 10:00am</p>
                    <p>Sunday 3rd May 2026 12:30pm</p>
                    <p>Monday 4th May 2026 10:00am</p>
                    <p>Tuesday 5th May 2026 10:00am</p>
                    <p>Wednesday 6th May 2026 10:00am</p>
                    <p>Thursday 7th May 2026 10:00am</p>
                    <p>Friday 8th May 2026 10:00am</p>
                    <p>Saturday 9th May 2026 10:00am</p>
                    <p>Sunday 10th May 2026 12:30pm</p>
                    <p>Monday 11th May 2026 10:00am</p>
                    <p>Tuesday 12th May 2026 10:00am</p>
                    <p>Wednesday 13th May 2026 10:00am</p>
                    <p>Thursday 14th May 2026 10:00am</p>
                    <p>Friday 15th May 2026 10:00am</p>
                    <p>Saturday 16th May 2026 10:00am</p>
                    <p>Sunday 17th May 2026 12:30pm</p>
                    <p>Monday 18th May 2026 10:00am</p>
                    <p>Tuesday 19th May 2026 10:00am</p>
                    <p>Wednesday 20th May 2026 10:00am</p>
                    <p>Thursday 21st May 2026 10:00am</p>
                    <p>Friday 22nd May 2026 10:00am</p>
                    <p>Saturday 23rd May 2026 10:00am</p>
                    <p>Sunday 24th May 2026 12:30pm</p>
                    <p>Monday 25th May 2026 10:00am</p>
                    <p>Tuesday 26th May 2026 10:00am</p>
                    <p>Wednesday 27th May 2026 10:00am</p>
                    <p>Thursday 28th May 2026 10:00am</p>
                    <p>Friday 29th May 2026 10:00am</p>
                    <p>Saturday 30th May 2026 10:00am</p>
                    <p>Sunday 31st May 2026 12:30pm</p>
                    <p>Monday 1st June 2026 10:00am</p>
                    <p>Tuesday 2nd June 2026 10:00am</p>
                    <p>Wednesday 3rd June 2026 10:00am</p>
                    <p>Thursday 4th June 2026 10:00am</p>
                    <p>Friday 5th June 2026 10:00am</p>
                    <p>Saturday 6th June 2026 10:00am</p>
                    <p>Sunday 7th June 2026 12:30pm</p>
                    <p>Monday 8th June 2026 10:00am</p>
                    <p>Tuesday 9th June 2026 10:00am</p>
                    <p>Wednesday 10th June 2026 10:00am</p>
                    <p>Thursday 11th June 2026 10:00am</p>
                    <p>Friday 12th June 2026 10:00am</p>
                    <p>Saturday 13th June 2026 10:00am</p>
                    <p>Sunday 14th June 2026 12:30pm</p>
                </div>

                <button class="accordion">Contact Details</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>

                <button class="accordion">Venue Details</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/Stories_From_The_Building.webp" alt="Stories From The Building exhibition poster"
            class="event-images">
        <div class="text-container">
            <h2>Stories From The Building</h2>
            <h3>Time: Saturday 2nd May 2026 10:00am</h3>
            <h4>Location: V and A</h4>
            <button id="myBtn5" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal5" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal5">&times;</span>
                <p>This exhibition at The McManus in Dundee shines a light on ten pioneering modern Scottish artists
                    whose bold visions and international acclaim have placed them among the greats of global art
                    history.</p>

                <p>These artists are Wilhelmina Barns-Graham, Robert Colquhoun, William Crozier, Alan Davie, William
                    Gear, William Johnstone, Robert MacBryde, Eduardo Paolozzi, William Scott and William Turnbull.</p>

                <p>All ten made a unique contribution to the development of modern art worldwide. All ten left their
                    home country to achieve success. All ten were immersed in international developments in art, centred
                    on London and Paris and subsequently New York.</p>

                <p>Border Crossings at The McManus pays tribute to the remarkable legacy of these artists, explores
                    their journeys and invites visitors to look at how Scotland's modern masters helped shape the art
                    scene worldwide.</p>

                <p>Opens Saturday 28th June 2025. Runs until Sunday 14th June 2026.</p>

                <p>Information published by Leisure and Culture Dundee. Free. Promoted By: Leisure and Culture Dundee
                </p>

                <button class="accordion">Dates</button>
                <div class="panel">
                    <p>Monday 20th April 2026 10:00am</p>
                    <p>Tuesday 21st April 2026 10:00am</p>
                    <p>Wednesday 22nd April 2026 10:00am</p>
                    <p>Thursday 23rd April 2026 10:00am</p>
                    <p>Friday 24th April 2026 10:00am</p>
                    <p>Saturday 25th April 2026 10:00am</p>
                    <p>Sunday 26th April 2026 10:00am</p>
                    <p>Monday 27th April 2026 10:00am</p>
                    <p>Tuesday 28th April 2026 10:00am</p>
                    <p>Wednesday 29th April 2026 10:00am</p>
                    <p>Thursday 30th April 2026 10:00am</p>
                    <p>Friday 1st May 2026 10:00am</p>
                    <p>Saturday 2nd May 2026 10:00am</p>
                    <p>Sunday 3rd May 2026 10:00am</p>
                    <p>Monday 4th May 2026 10:00am</p>
                    <p>Tuesday 5th May 2026 10:00am</p>
                    <p>Wednesday 6th May 2026 10:00am</p>
                    <p>Thursday 7th May 2026 10:00am</p>
                    <p>Friday 8th May 2026 10:00am</p>
                    <p>Saturday 9th May 2026 10:00am</p>
                    <p>Sunday 10th May 2026 10:00am</p>
                    <p>Monday 11th May 2026 10:00am</p>
                    <p>Tuesday 12th May 2026 10:00am</p>
                    <p>Wednesday 13th May 2026 10:00am</p>
                    <p>Thursday 14th May 2026 10:00am</p>
                    <p>Friday 15th May 2026 10:00am</p>
                    <p>Saturday 16th May 2026 10:00am</p>
                    <p>Sunday 17th May 2026 10:00am</p>
                    <p>Monday 18th May 2026 10:00am</p>
                    <p>Tuesday 19th May 2026 10:00am</p>
                    <p>Wednesday 20th May 2026 10:00am</p>
                    <p>Thursday 21st May 2026 10:00am</p>
                    <p>Friday 22nd May 2026 10:00am</p>
                    <p>Saturday 23rd May 2026 10:00am</p>
                    <p>Sunday 24th May 2026 10:00am</p>
                    <p>Monday 25th May 2026 10:00am</p>
                    <p>Tuesday 26th May 2026 10:00am</p>
                    <p>Wednesday 27th May 2026 10:00am</p>
                    <p>Thursday 28th May 2026 10:00am</p>
                    <p>Friday 29th May 2026 10:00am</p>
                    <p>Saturday 30th May 2026 10:00am</p>
                    <p>Sunday 31st May 2026 10:00am</p>
                    <p>Monday 1st June 2026 10:00am</p>
                    <p>Tuesday 2nd June 2026 10:00am</p>
                    <p>Wednesday 3rd June 2026 10:00am</p>
                    <p>Thursday 4th June 2026 10:00am</p>
                    <p>Friday 5th June 2026 10:00am</p>
                    <p>Saturday 6th June 2026 10:00am</p>
                    <p>Sunday 7th June 2026 10:00am</p>
                    <p>Monday 8th June 2026 10:00am</p>
                    <p>Tuesday 9th June 2026 10:00am</p>
                    <p>Wednesday 10th June 2026 10:00am</p>
                    <p>Thursday 11th June 2026 10:00am</p>
                    <p>Friday 12th June 2026 10:00am</p>
                    <p>Saturday 13th June 2026 10:00am</p>
                    <p>Sunday 14th June 2026 10:00am</p>
                    <p>Monday 15th June 2026 10:00am</p>
                    <p>Tuesday 16th June 2026 10:00am</p>
                    <p>Wednesday 17th June 2026 10:00am</p>
                    <p>Thursday 18th June 2026 10:00am</p>
                    <p>Friday 19th June 2026 10:00am</p>
                    <p>Saturday 20th June 2026 10:00am</p>
                    <p>Sunday 21st June 2026 10:00am</p>
                    <p>Monday 22nd June 2026 10:00am</p>
                    <p>Tuesday 23rd June 2026 10:00am</p>
                    <p>Wednesday 24th June 2026 10:00am</p>
                    <p>Thursday 25th June 2026 10:00am</p>
                    <p>Friday 26th June 2026 10:00am</p>
                    <p>Saturday 27th June 2026 10:00am</p>
                    <p>Sunday 28th June 2026 10:00am</p>
                    <p>Monday 29th June 2026 10:00am</p>
                    <p>Tuesday 30th June 2026 10:00am</p>
                    <p>Wednesday 1st July 2026 10:00am</p>
                    <p>Thursday 2nd July 2026 10:00am</p>
                    <p>Friday 3rd July 2026 10:00am</p>
                    <p>Saturday 4th July 2026 10:00am</p>
                    <p>Sunday 5th July 2026 10:00am</p>
                    <p>Monday 6th July 2026 10:00am</p>
                    <p>Tuesday 7th July 2026 10:00am</p>
                    <p>Wednesday 8th July 2026 10:00am</p>
                    <p>Thursday 9th July 2026 10:00am</p>
                    <p>Friday 10th July 2026 10:00am</p>
                    <p>Saturday 11th July 2026 10:00am</p>
                    <p>Sunday 12th July 2026 10:00am</p>
                    <p>Monday 13th July 2026 10:00am</p>
                    <p>Tuesday 14th July 2026 10:00am</p>
                    <p>Wednesday 15th July 2026 10:00am</p>
                    <p>Thursday 16th July 2026 10:00am</p>
                    <p>Friday 17th July 2026 10:00am</p>
                    <p>Saturday 18th July 2026 10:00am</p>
                    <p>Sunday 19th July 2026 10:00am</p>
                    <p>Monday 20th July 2026 10:00am</p>
                    <p>Tuesday 21st July 2026 10:00am</p>
                    <p>Wednesday 22nd July 2026 10:00am</p>
                    <p>Thursday 23rd July 2026 10:00am</p>
                    <p>Friday 24th July 2026 10:00am</p>
                    <p>Saturday 25th July 2026 10:00am</p>
                    <p>Sunday 26th July 2026 10:00am</p>
                    <p>Monday 27th July 2026 10:00am</p>
                    <p>Tuesday 28th July 2026 10:00am</p>
                    <p>Wednesday 29th July 2026 10:00am</p>
                    <p>Thursday 30th July 2026 10:00am</p>
                    <p>Friday 31st July 2026 10:00am</p>
                    <p>Saturday 1st August 2026 10:00am</p>
                    <p>Sunday 2nd August 2026 10:00am</p>
                    <p>Monday 3rd August 2026 10:00am</p>
                    <p>Tuesday 4th August 2026 10:00am</p>
                    <p>Wednesday 5th August 2026 10:00am</p>
                    <p>Thursday 6th August 2026 10:00am</p>
                    <p>Friday 7th August 2026 10:00am</p>
                    <p>Saturday 8th August 2026 10:00am</p>
                    <p>Sunday 9th August 2026 10:00am</p>
                    <p>Monday 10th August 2026 10:00am</p>
                    <p>Tuesday 11th August 2026 10:00am</p>
                    <p>Wednesday 12th August 2026 10:00am</p>
                    <p>Thursday 13th August 2026 10:00am</p>
                    <p>Friday 14th August 2026 10:00am</p>
                    <p>Saturday 15th August 2026 10:00am</p>
                    <p>Sunday 16th August 2026 10:00am</p>
                    <p>Monday 17th August 2026 10:00am</p>
                    <p>Tuesday 18th August 2026 10:00am</p>
                    <p>Wednesday 19th August 2026 10:00am</p>
                    <p>Thursday 20th August 2026 10:00am</p>
                    <p>Friday 21st August 2026 10:00am</p>
                    <p>Saturday 22nd August 2026 10:00am</p>
                    <p>Sunday 23rd August 2026 10:00am</p>
                    <p>Monday 24th August 2026 10:00am</p>
                    <p>Tuesday 25th August 2026 10:00am</p>
                    <p>Wednesday 26th August 2026 10:00am</p>
                    <p>Thursday 27th August 2026 10:00am</p>
                    <p>Friday 28th August 2026 10:00am</p>
                    <p>Saturday 29th August 2026 10:00am</p>
                    <p>Sunday 30th August 2026 10:00am</p>
                    <p>Monday 31st August 2026 10:00am</p>
                    <p>Tuesday 1st September 2026 10:00am</p>
                    <p>Wednesday 2nd September 2026 10:00am</p>
                    <p>Thursday 3rd September 2026 10:00am</p>
                    <p>Friday 4th September 2026 10:00am</p>
                    <p>Saturday 5th September 2026 10:00am</p>
                    <p>Sunday 6th September 2026 10:00am</p>
                    <p>Monday 7th September 2026 10:00am</p>
                    <p>Tuesday 8th September 2026 10:00am</p>
                    <p>Wednesday 9th September 2026 10:00am</p>
                    <p>Thursday 10th September 2026 10:00am</p>
                    <p>Friday 11th September 2026 10:00am</p>
                    <p>Saturday 12th September 2026 10:00am</p>
                    <p>Sunday 13th September 2026 10:00am</p>
                    <p>Monday 14th September 2026 10:00am</p>
                    <p>Tuesday 15th September 2026 10:00am</p>
                    <p>Wednesday 16th September 2026 10:00am</p>
                    <p>Thursday 17th September 2026 10:00am</p>
                    <p>Friday 18th September 2026 10:00am</p>
                    <p>Saturday 19th September 2026 10:00am</p>
                    <p>Sunday 20th September 2026 10:00am</p>
                    <p>Monday 21st September 2026 10:00am</p>
                    <p>Tuesday 22nd September 2026 10:00am</p>
                    <p>Wednesday 23rd September 2026 10:00am</p>
                    <p>Thursday 24th September 2026 10:00am</p>
                    <p>Friday 25th September 2026 10:00am</p>
                    <p>Saturday 26th September 2026 10:00am</p>
                    <p>Sunday 27th September 2026 10:00am</p>
                    <p>Monday 28th September 2026 10:00am</p>
                    <p>Tuesday 29th September 2026 10:00am</p>
                    <p>Wednesday 30th September 2026 10:00am</p>
                    <p>Thursday 1st October 2026 10:00am</p>
                    <p>Friday 2nd October 2026 10:00am</p>
                    <p>Saturday 3rd October 2026 10:00am</p>
                    <p>Sunday 4th October 2026 10:00am</p>
                    <p>Monday 5th October 2026 10:00am</p>
                    <p>Tuesday 6th October 2026 10:00am</p>
                    <p>Wednesday 7th October 2026 10:00am</p>
                    <p>Thursday 8th October 2026 10:00am</p>
                    <p>Friday 9th October 2026 10:00am</p>
                    <p>Saturday 10th October 2026 10:00am</p>
                    <p>Sunday 11th October 2026 10:00am</p>
                    <p>Monday 12th October 2026 10:00am</p>
                    <p>Tuesday 13th October 2026 10:00am</p>
                    <p>Wednesday 14th October 2026 10:00am</p>
                    <p>Thursday 15th October 2026 10:00am</p>
                    <p>Friday 16th October 2026 10:00am</p>
                    <p>Saturday 17th October 2026 10:00am</p>
                    <p>Sunday 18th October 2026 10:00am</p>
                    <p>Monday 19th October 2026 10:00am</p>
                    <p>Tuesday 20th October 2026 10:00am</p>
                    <p>Wednesday 21st October 2026 10:00am</p>
                    <p>Thursday 22nd October 2026 10:00am</p>
                    <p>Friday 23rd October 2026 10:00am</p>
                    <p>Saturday 24th October 2026 10:00am</p>
                    <p>Sunday 25th October 2026 10:00am</p>
                    <p>Monday 26th October 2026 10:00am</p>
                    <p>Tuesday 27th October 2026 10:00am</p>
                    <p>Wednesday 28th October 2026 10:00am</p>
                    <p>Thursday 29th October 2026 10:00am</p>
                    <p>Friday 30th October 2026 10:00am</p>
                    <p>Saturday 31st October 2026 10:00am</p>
                    <p>Sunday 1st November 2026 10:00am</p>
                    <p>Monday 2nd November 2026 10:00am</p>
                    <p>Tuesday 3rd November 2026 10:00am</p>
                    <p>Wednesday 4th November 2026 10:00am</p>
                    <p>Thursday 5th November 2026 10:00am</p>
                    <p>Friday 6th November 2026 10:00am</p>
                    <p>Saturday 7th November 2026 10:00am</p>
                    <p>Sunday 8th November 2026 10:00am</p>
                    <p>Monday 9th November 2026 10:00am</p>
                    <p>Tuesday 10th November 2026 10:00am</p>
                    <p>Wednesday 11th November 2026 10:00am</p>
                    <p>Thursday 12th November 2026 10:00am</p>
                    <p>Friday 13th November 2026 10:00am</p>
                    <p>Saturday 14th November 2026 10:00am</p>
                    <p>Sunday 15th November 2026 10:00am</p>
                    <p>Monday 16th November 2026 10:00am</p>
                    <p>Tuesday 17th November 2026 10:00am</p>
                    <p>Wednesday 18th November 2026 10:00am</p>
                    <p>Thursday 19th November 2026 10:00am</p>
                    <p>Friday 20th November 2026 10:00am</p>
                    <p>Saturday 21st November 2026 10:00am</p>
                    <p>Sunday 22nd November 2026 10:00am</p>
                    <p>Monday 23rd November 2026 10:00am</p>
                    <p>Tuesday 24th November 2026 10:00am</p>
                    <p>Wednesday 25th November 2026 10:00am</p>
                    <p>Thursday 26th November 2026 10:00am</p>
                    <p>Friday 27th November 2026 10:00am</p>
                    <p>Saturday 28th November 2026 10:00am</p>
                    <p>Sunday 29th November 2026 10:00am</p>
                    <p>Monday 30th November 2026 10:00am</p>
                    <p>Tuesday 1st December 2026 10:00am</p>
                    <p>Wednesday 2nd December 2026 10:00am</p>
                    <p>Thursday 3rd December 2026 10:00am</p>
                    <p>Friday 4th December 2026 10:00am</p>
                    <p>Saturday 5th December 2026 10:00am</p>
                    <p>Sunday 6th December 2026 10:00am</p>
                    <p>Monday 7th December 2026 10:00am</p>
                    <p>Tuesday 8th December 2026 10:00am</p>
                    <p>Wednesday 9th December 2026 10:00am</p>
                    <p>Thursday 10th December 2026 10:00am</p>
                    <p>Friday 11th December 2026 10:00am</p>
                    <p>Saturday 12th December 2026 10:00am</p>
                    <p>Sunday 13th December 2026 10:00am</p>
                    <p>Monday 14th December 2026 10:00am</p>
                    <p>Tuesday 15th December 2026 10:00am</p>
                    <p>Wednesday 16th December 2026 10:00am</p>
                    <p>Thursday 17th December 2026 10:00am</p>
                    <p>Friday 18th December 2026 10:00am</p>
                    <p>Saturday 19th December 2026 10:00am</p>
                    <p>Sunday 20th December 2026 10:00am</p>
                    <p>Monday 21st December 2026 10:00am</p>
                    <p>Tuesday 22nd December 2026 10:00am</p>
                    <p>Wednesday 23rd December 2026 10:00am</p>
                    <p>Thursday 24th December 2026 10:00am</p>
                    <p>Sunday 27th December 2026 10:00am</p>
                    <p>Monday 28th December 2026 10:00am</p>
                    <p>Tuesday 29th December 2026 10:00am</p>
                    <p>Wednesday 30th December 2026 10:00am</p>
                    <p>Thursday 31st December 2026 10:00am</p>
                    <p>Wednesday 3rd February 2027 10:00am</p>
                </div>

                <button class="accordion">Contact Details</button>
                <div class="panel">
                    <p><a href="http://www.vam.ac.uk/dundee/whatson/exhibitions/stories-from-the-building"
                            target="_blank">http://www.vam.ac.uk/dundee/whatson/exhibitions/stories-from-the-building</a>
                    </p>
                </div>

                <button class="accordion">Venue Details</button>
                <div class="panel">
                    <p>V and A</p>
                    <p>1 Riverside Esplanade</p>
                    <p>Dundee</p>
                    <p>DD1 4EZ</p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/Scottish_Design_Galleries.webp" alt="Scottish Design Galleries exhibition poster"
            class="event-images">
        <div class="text-container">
            <h2>Scottish Design Galleries</h2>
            <h3>Time: Saturday 2nd May 2026 10:00am</h3>
            <h4>Location: V and A</h4>
            <button id="myBtn6" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal6" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal6">&times;</span>
                <p>This exhibition at The McManus in Dundee shines a light on ten pioneering modern Scottish artists
                    whose bold visions and international acclaim have placed them among the greats of global art
                    history.</p>

                <p>These artists are Wilhelmina Barns-Graham, Robert Colquhoun, William Crozier, Alan Davie, William
                    Gear, William Johnstone, Robert MacBryde, Eduardo Paolozzi, William Scott and William Turnbull.</p>

                <p>All ten made a unique contribution to the development of modern art worldwide. All ten left their
                    home country to achieve success. All ten were immersed in international developments in art, centred
                    on London and Paris and subsequently New York.</p>

                <p>Border Crossings at The McManus pays tribute to the remarkable legacy of these artists, explores
                    their journeys and invites visitors to look at how Scotland's modern masters helped shape the art
                    scene worldwide.</p>

                <p>Opens Saturday 28th June 2025. Runs until Sunday 14th June 2026.</p>

                <p>Information published by Leisure and Culture Dundee. Free. Promoted By: Leisure and Culture Dundee
                </p>

                <button class="accordion">Dates</button>
                <div class="panel">
                    <p>Monday 20th April 2026 10:00am</p>
                    <p>Tuesday 21st April 2026 10:00am</p>
                    <p>Wednesday 22nd April 2026 10:00am</p>
                    <p>Thursday 23rd April 2026 10:00am</p>
                    <p>Friday 24th April 2026 10:00am</p>
                    <p>Saturday 25th April 2026 10:00am</p>
                    <p>Sunday 26th April 2026 10:00am</p>
                    <p>Monday 27th April 2026 10:00am</p>
                    <p>Tuesday 28th April 2026 10:00am</p>
                    <p>Wednesday 29th April 2026 10:00am</p>
                    <p>Thursday 30th April 2026 10:00am</p>
                    <p>Friday 1st May 2026 10:00am</p>
                    <p>Saturday 2nd May 2026 10:00am</p>
                    <p>Sunday 3rd May 2026 10:00am</p>
                    <p>Monday 4th May 2026 10:00am</p>
                    <p>Tuesday 5th May 2026 10:00am</p>
                    <p>Wednesday 6th May 2026 10:00am</p>
                    <p>Thursday 7th May 2026 10:00am</p>
                    <p>Friday 8th May 2026 10:00am</p>
                    <p>Saturday 9th May 2026 10:00am</p>
                    <p>Sunday 10th May 2026 10:00am</p>
                    <p>Monday 11th May 2026 10:00am</p>
                    <p>Tuesday 12th May 2026 10:00am</p>
                    <p>Wednesday 13th May 2026 10:00am</p>
                    <p>Thursday 14th May 2026 10:00am</p>
                    <p>Friday 15th May 2026 10:00am</p>
                    <p>Saturday 16th May 2026 10:00am</p>
                    <p>Sunday 17th May 2026 10:00am</p>
                    <p>Monday 18th May 2026 10:00am</p>
                    <p>Tuesday 19th May 2026 10:00am</p>
                    <p>Wednesday 20th May 2026 10:00am</p>
                    <p>Thursday 21st May 2026 10:00am</p>
                    <p>Friday 22nd May 2026 10:00am</p>
                    <p>Saturday 23rd May 2026 10:00am</p>
                    <p>Sunday 24th May 2026 10:00am</p>
                    <p>Monday 25th May 2026 10:00am</p>
                    <p>Tuesday 26th May 2026 10:00am</p>
                    <p>Wednesday 27th May 2026 10:00am</p>
                    <p>Thursday 28th May 2026 10:00am</p>
                    <p>Friday 29th May 2026 10:00am</p>
                    <p>Saturday 30th May 2026 10:00am</p>
                    <p>Sunday 31st May 2026 10:00am</p>
                    <p>Monday 1st June 2026 10:00am</p>
                    <p>Tuesday 2nd June 2026 10:00am</p>
                    <p>Wednesday 3rd June 2026 10:00am</p>
                    <p>Thursday 4th June 2026 10:00am</p>
                    <p>Friday 5th June 2026 10:00am</p>
                    <p>Saturday 6th June 2026 10:00am</p>
                    <p>Sunday 7th June 2026 10:00am</p>
                    <p>Monday 8th June 2026 10:00am</p>
                    <p>Tuesday 9th June 2026 10:00am</p>
                    <p>Wednesday 10th June 2026 10:00am</p>
                    <p>Thursday 11th June 2026 10:00am</p>
                    <p>Friday 12th June 2026 10:00am</p>
                    <p>Saturday 13th June 2026 10:00am</p>
                    <p>Sunday 14th June 2026 10:00am</p>
                    <p>Monday 15th June 2026 10:00am</p>
                    <p>Tuesday 16th June 2026 10:00am</p>
                    <p>Wednesday 17th June 2026 10:00am</p>
                    <p>Thursday 18th June 2026 10:00am</p>
                    <p>Friday 19th June 2026 10:00am</p>
                    <p>Saturday 20th June 2026 10:00am</p>
                    <p>Sunday 21st June 2026 10:00am</p>
                    <p>Monday 22nd June 2026 10:00am</p>
                    <p>Tuesday 23rd June 2026 10:00am</p>
                    <p>Wednesday 24th June 2026 10:00am</p>
                    <p>Thursday 25th June 2026 10:00am</p>
                    <p>Friday 26th June 2026 10:00am</p>
                    <p>Saturday 27th June 2026 10:00am</p>
                    <p>Sunday 28th June 2026 10:00am</p>
                    <p>Monday 29th June 2026 10:00am</p>
                    <p>Tuesday 30th June 2026 10:00am</p>
                    <p>Wednesday 1st July 2026 10:00am</p>
                    <p>Thursday 2nd July 2026 10:00am</p>
                    <p>Friday 3rd July 2026 10:00am</p>
                    <p>Saturday 4th July 2026 10:00am</p>
                    <p>Sunday 5th July 2026 10:00am</p>
                    <p>Monday 6th July 2026 10:00am</p>
                    <p>Tuesday 7th July 2026 10:00am</p>
                    <p>Wednesday 8th July 2026 10:00am</p>
                    <p>Thursday 9th July 2026 10:00am</p>
                    <p>Friday 10th July 2026 10:00am</p>
                    <p>Saturday 11th July 2026 10:00am</p>
                    <p>Sunday 12th July 2026 10:00am</p>
                    <p>Monday 13th July 2026 10:00am</p>
                    <p>Tuesday 14th July 2026 10:00am</p>
                    <p>Wednesday 15th July 2026 10:00am</p>
                    <p>Thursday 16th July 2026 10:00am</p>
                    <p>Friday 17th July 2026 10:00am</p>
                    <p>Saturday 18th July 2026 10:00am</p>
                    <p>Sunday 19th July 2026 10:00am</p>
                    <p>Monday 20th July 2026 10:00am</p>
                    <p>Tuesday 21st July 2026 10:00am</p>
                    <p>Wednesday 22nd July 2026 10:00am</p>
                    <p>Thursday 23rd July 2026 10:00am</p>
                    <p>Friday 24th July 2026 10:00am</p>
                    <p>Saturday 25th July 2026 10:00am</p>
                    <p>Sunday 26th July 2026 10:00am</p>
                    <p>Monday 27th July 2026 10:00am</p>
                    <p>Tuesday 28th July 2026 10:00am</p>
                    <p>Wednesday 29th July 2026 10:00am</p>
                    <p>Thursday 30th July 2026 10:00am</p>
                    <p>Friday 31st July 2026 10:00am</p>
                    <p>Saturday 1st August 2026 10:00am</p>
                    <p>Sunday 2nd August 2026 10:00am</p>
                    <p>Monday 3rd August 2026 10:00am</p>
                    <p>Tuesday 4th August 2026 10:00am</p>
                    <p>Wednesday 5th August 2026 10:00am</p>
                    <p>Thursday 6th August 2026 10:00am</p>
                    <p>Friday 7th August 2026 10:00am</p>
                    <p>Saturday 8th August 2026 10:00am</p>
                    <p>Sunday 9th August 2026 10:00am</p>
                    <p>Monday 10th August 2026 10:00am</p>
                    <p>Tuesday 11th August 2026 10:00am</p>
                    <p>Wednesday 12th August 2026 10:00am</p>
                    <p>Thursday 13th August 2026 10:00am</p>
                    <p>Friday 14th August 2026 10:00am</p>
                    <p>Saturday 15th August 2026 10:00am</p>
                    <p>Sunday 16th August 2026 10:00am</p>
                    <p>Monday 17th August 2026 10:00am</p>
                    <p>Tuesday 18th August 2026 10:00am</p>
                    <p>Wednesday 19th August 2026 10:00am</p>
                    <p>Thursday 20th August 2026 10:00am</p>
                    <p>Friday 21st August 2026 10:00am</p>
                    <p>Saturday 22nd August 2026 10:00am</p>
                    <p>Sunday 23rd August 2026 10:00am</p>
                    <p>Monday 24th August 2026 10:00am</p>
                    <p>Tuesday 25th August 2026 10:00am</p>
                    <p>Wednesday 26th August 2026 10:00am</p>
                    <p>Thursday 27th August 2026 10:00am</p>
                    <p>Friday 28th August 2026 10:00am</p>
                    <p>Saturday 29th August 2026 10:00am</p>
                    <p>Sunday 30th August 2026 10:00am</p>
                    <p>Monday 31st August 2026 10:00am</p>
                    <p>Tuesday 1st September 2026 10:00am</p>
                    <p>Wednesday 2nd September 2026 10:00am</p>
                    <p>Thursday 3rd September 2026 10:00am</p>
                    <p>Friday 4th September 2026 10:00am</p>
                    <p>Saturday 5th September 2026 10:00am</p>
                    <p>Sunday 6th September 2026 10:00am</p>
                    <p>Monday 7th September 2026 10:00am</p>
                    <p>Tuesday 8th September 2026 10:00am</p>
                    <p>Wednesday 9th September 2026 10:00am</p>
                    <p>Thursday 10th September 2026 10:00am</p>
                    <p>Friday 11th September 2026 10:00am</p>
                    <p>Saturday 12th September 2026 10:00am</p>
                    <p>Sunday 13th September 2026 10:00am</p>
                    <p>Monday 14th September 2026 10:00am</p>
                    <p>Tuesday 15th September 2026 10:00am</p>
                    <p>Wednesday 16th September 2026 10:00am</p>
                    <p>Thursday 17th September 2026 10:00am</p>
                    <p>Friday 18th September 2026 10:00am</p>
                    <p>Saturday 19th September 2026 10:00am</p>
                    <p>Sunday 20th September 2026 10:00am</p>
                    <p>Monday 21st September 2026 10:00am</p>
                    <p>Tuesday 22nd September 2026 10:00am</p>
                    <p>Wednesday 23rd September 2026 10:00am</p>
                    <p>Thursday 24th September 2026 10:00am</p>
                    <p>Friday 25th September 2026 10:00am</p>
                    <p>Saturday 26th September 2026 10:00am</p>
                    <p>Sunday 27th September 2026 10:00am</p>
                    <p>Monday 28th September 2026 10:00am</p>
                    <p>Tuesday 29th September 2026 10:00am</p>
                    <p>Wednesday 30th September 2026 10:00am</p>
                    <p>Thursday 1st October 2026 10:00am</p>
                    <p>Friday 2nd October 2026 10:00am</p>
                    <p>Saturday 3rd October 2026 10:00am</p>
                    <p>Sunday 4th October 2026 10:00am</p>
                    <p>Monday 5th October 2026 10:00am</p>
                    <p>Tuesday 6th October 2026 10:00am</p>
                    <p>Wednesday 7th October 2026 10:00am</p>
                    <p>Thursday 8th October 2026 10:00am</p>
                    <p>Friday 9th October 2026 10:00am</p>
                    <p>Saturday 10th October 2026 10:00am</p>
                    <p>Sunday 11th October 2026 10:00am</p>
                    <p>Monday 12th October 2026 10:00am</p>
                    <p>Tuesday 13th October 2026 10:00am</p>
                    <p>Wednesday 14th October 2026 10:00am</p>
                    <p>Thursday 15th October 2026 10:00am</p>
                    <p>Friday 16th October 2026 10:00am</p>
                    <p>Saturday 17th October 2026 10:00am</p>
                    <p>Sunday 18th October 2026 10:00am</p>
                    <p>Monday 19th October 2026 10:00am</p>
                    <p>Tuesday 20th October 2026 10:00am</p>
                    <p>Wednesday 21st October 2026 10:00am</p>
                    <p>Thursday 22nd October 2026 10:00am</p>
                    <p>Friday 23rd October 2026 10:00am</p>
                    <p>Saturday 24th October 2026 10:00am</p>
                    <p>Sunday 25th October 2026 10:00am</p>
                    <p>Monday 26th October 2026 10:00am</p>
                    <p>Tuesday 27th October 2026 10:00am</p>
                    <p>Wednesday 28th October 2026 10:00am</p>
                    <p>Thursday 29th October 2026 10:00am</p>
                    <p>Friday 30th October 2026 10:00am</p>
                    <p>Saturday 31st October 2026 10:00am</p>
                    <p>Sunday 1st November 2026 10:00am</p>
                    <p>Monday 2nd November 2026 10:00am</p>
                    <p>Tuesday 3rd November 2026 10:00am</p>
                    <p>Wednesday 4th November 2026 10:00am</p>
                    <p>Thursday 5th November 2026 10:00am</p>
                    <p>Friday 6th November 2026 10:00am</p>
                    <p>Saturday 7th November 2026 10:00am</p>
                    <p>Sunday 8th November 2026 10:00am</p>
                    <p>Monday 9th November 2026 10:00am</p>
                    <p>Tuesday 10th November 2026 10:00am</p>
                    <p>Wednesday 11th November 2026 10:00am</p>
                    <p>Thursday 12th November 2026 10:00am</p>
                    <p>Friday 13th November 2026 10:00am</p>
                    <p>Saturday 14th November 2026 10:00am</p>
                    <p>Sunday 15th November 2026 10:00am</p>
                    <p>Monday 16th November 2026 10:00am</p>
                    <p>Tuesday 17th November 2026 10:00am</p>
                    <p>Wednesday 18th November 2026 10:00am</p>
                    <p>Thursday 19th November 2026 10:00am</p>
                    <p>Friday 20th November 2026 10:00am</p>
                    <p>Saturday 21st November 2026 10:00am</p>
                    <p>Sunday 22nd November 2026 10:00am</p>
                    <p>Monday 23rd November 2026 10:00am</p>
                    <p>Tuesday 24th November 2026 10:00am</p>
                    <p>Wednesday 25th November 2026 10:00am</p>
                    <p>Thursday 26th November 2026 10:00am</p>
                    <p>Friday 27th November 2026 10:00am</p>
                    <p>Saturday 28th November 2026 10:00am</p>
                    <p>Sunday 29th November 2026 10:00am</p>
                    <p>Monday 30th November 2026 10:00am</p>
                    <p>Tuesday 1st December 2026 10:00am</p>
                    <p>Wednesday 2nd December 2026 10:00am</p>
                    <p>Thursday 3rd December 2026 10:00am</p>
                    <p>Friday 4th December 2026 10:00am</p>
                    <p>Saturday 5th December 2026 10:00am</p>
                    <p>Sunday 6th December 2026 10:00am</p>
                    <p>Monday 7th December 2026 10:00am</p>
                    <p>Tuesday 8th December 2026 10:00am</p>
                    <p>Wednesday 9th December 2026 10:00am</p>
                    <p>Thursday 10th December 2026 10:00am</p>
                    <p>Friday 11th December 2026 10:00am</p>
                    <p>Saturday 12th December 2026 10:00am</p>
                    <p>Sunday 13th December 2026 10:00am</p>
                    <p>Monday 14th December 2026 10:00am</p>
                    <p>Tuesday 15th December 2026 10:00am</p>
                    <p>Wednesday 16th December 2026 10:00am</p>
                    <p>Thursday 17th December 2026 10:00am</p>
                    <p>Friday 18th December 2026 10:00am</p>
                    <p>Saturday 19th December 2026 10:00am</p>
                    <p>Sunday 20th December 2026 10:00am</p>
                    <p>Monday 21st December 2026 10:00am</p>
                    <p>Tuesday 22nd December 2026 10:00am</p>
                    <p>Wednesday 23rd December 2026 10:00am</p>
                    <p>Thursday 24th December 2026 10:00am</p>
                    <p>Sunday 27th December 2026 10:00am</p>
                    <p>Monday 28th December 2026 10:00am</p>
                    <p>Tuesday 29th December 2026 10:00am</p>
                    <p>Wednesday 30th December 2026 10:00am</p>
                    <p>Thursday 31st December 2026 10:00am</p>
                </div>

                <button class="accordion">Contact Details</button>
                <div class="panel">
                    <p><a href="http://www.vam.ac.uk/dundee/whatson/exhibitions/scottish-design-galleries"
                            target="_blank">http://www.vam.ac.uk/dundee/whatson/exhibitions/scottish-design-galleries</a>
                    </p>
                </div>

                <button class="accordion">Venue Details</button>
                <div class="panel">
                    <p>V and A</p>
                    <p>1 Riverside Esplanade</p>
                    <p>Dundee</p>
                    <p>DD1 4EZ</p>
                    <p><a href="http://www.vam.ac.uk/dundee" target="_blank">http://www.vam.ac.uk/dundee</a></p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/Adult_Acting_Course_Level_II_Intermediate.webp"
            alt="Adult Acting Course - Level II - Intermediate poster" class="event-images">
        <div class="text-container">
            <h2>Adult Acting Course - Level II - Intermediate</h2>
            <h3>Time: Saturday 2nd May 2026 10:00am</h3>
            <h4>Location: Tayside Deaf Hub</h4>
            <button id="myBtn7" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal7" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal7">&times;</span>
                <p>This exhibition at The McManus in Dundee shines a light on ten pioneering modern Scottish artists
                    whose bold visions and international acclaim have placed them among the greats of global art
                    history.</p>

                <p>These artists are Wilhelmina Barns-Graham, Robert Colquhoun, William Crozier, Alan Davie, William
                    Gear, William Johnstone, Robert MacBryde, Eduardo Paolozzi, William Scott and William Turnbull.</p>

                <p>All ten made a unique contribution to the development of modern art worldwide. All ten left their
                    home country to achieve success. All ten were immersed in international developments in art, centred
                    on London and Paris and subsequently New York.</p>

                <p>Border Crossings at The McManus pays tribute to the remarkable legacy of these artists, explores
                    their journeys and invites visitors to look at how Scotland's modern masters helped shape the art
                    scene worldwide.</p>

                <p>Opens Saturday 28th June 2025. Runs until Sunday 14th June 2026.</p>

                <p>Information published by Leisure and Culture Dundee. Free. Promoted By: Leisure and Culture Dundee
                </p>

                <button class="accordion">Dates</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>

                <button class="accordion">Contact Details</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>

                <button class="accordion">Venue Details</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/FACT_or_FICTION_Marvellous_Motion.webp"
            alt="FACT or FICTION: Marvellous Motion exhibition poster" class="event-images">
        <div class="text-container">
            <h2>FACT or FICTION: Marvellous Motion</h2>
            <h3>Time: Saturday 2nd May 2026 10:00am</h3>
            <h4>Location: Dundee Science Centre</h4>
            <button id="myBtn8" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal8" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal8">&times;</span>
                <p>This exhibition at The McManus in Dundee shines a light on ten pioneering modern Scottish artists
                    whose bold visions and international acclaim have placed them among the greats of global art
                    history.</p>

                <p>These artists are Wilhelmina Barns-Graham, Robert Colquhoun, William Crozier, Alan Davie, William
                    Gear, William Johnstone, Robert MacBryde, Eduardo Paolozzi, William Scott and William Turnbull.</p>

                <p>All ten made a unique contribution to the development of modern art worldwide. All ten left their
                    home country to achieve success. All ten were immersed in international developments in art, centred
                    on London and Paris and subsequently New York.</p>

                <p>Border Crossings at The McManus pays tribute to the remarkable legacy of these artists, explores
                    their journeys and invites visitors to look at how Scotland's modern masters helped shape the art
                    scene worldwide.</p>

                <p>Opens Saturday 28th June 2025. Runs until Sunday 14th June 2026.</p>

                <p>Information published by Leisure and Culture Dundee. Free. Promoted By: Leisure and Culture Dundee
                </p>

                <button class="accordion">Dates</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>

                <button class="accordion">Contact Details</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>

                <button class="accordion">Venue Details</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/Guided_Tour_of_Ancient_Dundee_Howff_Cemetery.webp"
            alt="Guided Tour of Ancient Dundee Howff Cemetery poster" class="event-images">
        <div class="text-container">
            <h2>Guided Tour of Ancient Dundee Howff Cemetery</h2>
            <h3>Time: Saturday 2nd May 2026 11:00am</h3>
            <h4>Location: Museum of Modern Art</h4>
            <button id="myBtn9" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal9" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal9">&times;</span>
                <p>This exhibition at The McManus in Dundee shines a light on ten pioneering modern Scottish artists
                    whose bold visions and international acclaim have placed them among the greats of global art
                    history.</p>

                <p>These artists are Wilhelmina Barns-Graham, Robert Colquhoun, William Crozier, Alan Davie, William
                    Gear, William Johnstone, Robert MacBryde, Eduardo Paolozzi, William Scott and William Turnbull.</p>

                <p>All ten made a unique contribution to the development of modern art worldwide. All ten left their
                    home country to achieve success. All ten were immersed in international developments in art, centred
                    on London and Paris and subsequently New York.</p>

                <p>Border Crossings at The McManus pays tribute to the remarkable legacy of these artists, explores
                    their journeys and invites visitors to look at how Scotland's modern masters helped shape the art
                    scene worldwide.</p>

                <p>Opens Saturday 28th June 2025. Runs until Sunday 14th June 2026.</p>

                <p>Information published by Leisure and Culture Dundee. Free. Promoted By: Leisure and Culture Dundee
                </p>

                <button class="accordion">Dates</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>

                <button class="accordion">Contact Details</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>

                <button class="accordion">Venue Details</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/Cmere.webp" alt="C'mere event poster" class="event-images">
        <div class="text-container">
            <h2>C'mere</h2>
            <h3>Time: Howff Graveyard</h3>
            <h4>Location: Generator Project</h4>
            <button id="myBtn10" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal10" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal10">&times;</span>
                <p>This exhibition at The McManus in Dundee shines a light on ten pioneering modern Scottish artists
                    whose bold visions and international acclaim have placed them among the greats of global art
                    history.</p>

                <p>These artists are Wilhelmina Barns-Graham, Robert Colquhoun, William Crozier, Alan Davie, William
                    Gear, William Johnstone, Robert MacBryde, Eduardo Paolozzi, William Scott and William Turnbull.</p>

                <p>All ten made a unique contribution to the development of modern art worldwide. All ten left their
                    home country to achieve success. All ten were immersed in international developments in art, centred
                    on London and Paris and subsequently New York.</p>

                <p>Border Crossings at The McManus pays tribute to the remarkable legacy of these artists, explores
                    their journeys and invites visitors to look at how Scotland's modern masters helped shape the art
                    scene worldwide.</p>

                <p>Opens Saturday 28th June 2025. Runs until Sunday 14th June 2026.</p>

                <p>Information published by Leisure and Culture Dundee. Free. Promoted By: Leisure and Culture Dundee
                </p>

                <button class="accordion">Dates</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>

                <button class="accordion">Contact Details</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>

                <button class="accordion">Venue Details</button>
                <div class="panel">
                    <p>Lorem ipsum dolor sit amet...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
Components::pageFooter();

?>