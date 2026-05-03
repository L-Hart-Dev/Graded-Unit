<?php
// Start the session.
session_start();

require "classes/components.php";

// Render the shared page header.
Components::pageHeader("College Events", ["main", $_SESSION["theme"] ?? "light"], []);
?>

<h1>Welcome to the college events page</h1>

<div class="row-local">
    <div class="columns" id="font">
        <img src="images/robot-wars.jpg" alt="Robot Wars, Showcase and Awards exhibition poster" class="event-image">
        <div class="text-container">
            <h2>Robot Wars, Showcase and Awards</h2>
            <h3>Time: Wednesday 22rd of April 10:30AM</h3>
            <h4>Location: Main Atrium</h4>
            <button id="myBtn1" class="button auth-submit">Read More...</button>
        </div>
            <!-- This, local-events and staff pages are all using the same modal system to get the popups containing detailed information about each event or staff member.
             it's a bit of a rough job and I'm sure there are better ways of doing this which I'd like to do for future development HOWEVER!!! most info I'd like to have set up so that an admin is capable of accessing a page that would let them implement information into these boxes directly and have that info hosted on a databse similar to how the forum works. -->
        <!-- The Modal -->
        <div id="myModal1" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal1">&times;</span>
                <p style="font-weight: bold;">Group – The Computing Department</p>

                <p>This year we have decided to bring together the Robot Wars and Awards into one day where we can pause
                    for a little bit and have some fun.</p>

                <p>TThe event takes place this Wednesday 22rd of April. All students are welcome to attend even if they
                    do not normally attend on a Wednesday. Prize winners in particular are asked to make every effort to
                    come along to receive their prize.</p>

                <p style="font-weight: bold;">Robot Wars - Main Atrium</p>

                <p>10:30 - Battles Commence
                    11:50 - Judging and Announcement of the Winners</p>

                <p style="font-weight: bold;">Awards and Showcase - All Students</p>

                <p>1pm to 1:30pm - Awards in Lecture Theatre 2 - All Students
                    2pm to 4pm - Showcase Computing Rooms.</p>

                <p style="font-weight: bold;">Showcase Rooms</p>

                <p>The showcase is a chance to show off all the good work that you've been doing over the year - this
                    would have been confirmed with a lecturer or group tutor. All students are encouraged to come along
                    - it's a relaxed afternoon for conversations - no stress of formal presentations or anything like
                    that. More information to follow.</p>

                <table>
                    <tr style="font-weight: bold;">
                        <th>Room</th>
                        <th>Class/Group</th>
                    </tr>
                    <tr>
                        <td>Y346</td>
                        <td>CLASS - Please don't enter.</td>
                    </tr>
                    <tr>
                        <td>Y347a</td>
                        <td>HNC/D Cyber</td>
                    </tr>
                    <tr>
                        <td>Y348-%350</td>
                        <td>HNC/D Games</td>
                    </tr>
                    <tr>
                        <td>Y352</td>
                        <td>Software</td>
                    </tr>
                    <tr>
                        <td>Y353-Y354</td>
                        <td>Certificate Level 5 (inc Arbroath)</td>
                    </tr>
                    <tr>
                        <td>Y355-Y357</td>
                        <td>Certificate Level 6</td>
                    </tr>

                    <tr>
                        <td>Esports Teaching</td>
                        <td>Esports Students (all)</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/medal.jpg" alt="🏆Computing Award Winners 2026! exhibition poster"
            class="event-images">
        <div class="text-container">
            <h2>🏆Computing Award Winners 2026!</h2>
            <h3>Time: Wednesday April 22nd</h3>
            <h4>Location: Main Atrium</h4>
            <button id="myBtn2" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal2" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal2">&times;</span>
                <p style="font-weight: bold;">Group – The Computing Department</p>

                <p>Welcome back everyone, hope you had a nice holiday. We're back into the last weeks of the academic
                    year and this week we have our Robotwars and Awards for 2026. It's come around really quickly this
                    year! Details of the rooms and times will be sent out soon!</p>

                <p>First of all though, we congratulate the prize winners, who have been nominated based on their
                    efforts over the year.</p>

                <p>Class awards will be awarded on Wednesday afternoon! The Whole College awards are part of a separate
                    ceremony and students will be contacted individually for this!</p>

                <p>Congratulations to everyone who won!</p>

                <h1 style="font-weight: bold;">Whole College Awards - These are collected at the College Ceremony</h1>

                <table>
                    <tr style="font-weight: bold;">
                        <th>Class</th>
                        <th>Student Name</th>
                    </tr>
                    <tr>
                        <td>Certificate in Computing Award (Level 5)</td>
                        <td>Connor Roberts</td>
                    </tr>
                    <tr>
                        <td>Certificate in Computing Award (Level 6)</td>
                        <td>Abbie Grant</td>
                    </tr>
                    <tr>
                        <td>Cyber Security Prize</td>
                        <td>Fabian Poplewski</td>
                    </tr>
                    <tr>
                        <td>Esports Prize</td>
                        <td>Jonathan Kelly</td>
                    </tr>
                    <tr>
                        <td>Games Development Prize (Ninja Kiwi)</td>
                        <td>Lewis Taylor</td>
                    </tr>
                    <tr>
                        <td>Software Development Prize (Bitwise)</td>
                        <td>Nova McCaskie</td>
                    </tr>
                </table>

                <h1 style="font-weight: bold;">Computing Class Awards</h1>

                <table>
                    <tr style="font-weight: bold;">
                        <th>Class</th>
                        <th>Student Name</th>
                    </tr>
                    <tr>
                        <td>HNC Cyber Security</td>
                        <td>Fabian Poplewski</td>
                    </tr>
                    <tr>
                        <td>HND Cyber Security</td>
                        <td>Adam McCulloch</td>
                    </tr>
                    <tr>
                        <td>HNC Games Development</td>
                        <td>Lewis Taylor</td>
                    </tr>
                    <tr>
                        <td>HND Games Development</td>
                        <td>Lewis Taylor</td>
                    </tr>
                    <tr>
                        <td>HNC Software Development</td>
                        <td>Nova McCaskie</td>
                    </tr>
                    <tr>
                        <td>HND Software Development</td>
                        <td>Nova McCaskie</td>
                    </tr>

                    <tr>
                        <td>Certificate Level 5 (inc Arbroath)</td>
                        <td>Connor Roberts</td>
                    </tr>

                    <tr>
                        <td>Certificate Level 6</td>
                        <td>Abbie Grant</td>
                    </tr>

                    <tr>
                        <td>Esports Students (all)</td>
                        <td>Jonathan Kelly</td>
                    </tr>

                </table>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/medal.jpg" alt="Showcase and Awards 2026 exhibition poster" class="event-images">
        <div class="text-container">
            <h2>Showcase and Awards 2026</h2>
            <h3>Time: Wednesday April 22nd</h3>
            <h4>Location: Main Atrium</h4>
            <button id="myBtn3" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal3" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal3">&times;</span>
                <p style="font-weight: bold;">Group – The Computing Department</p>

                <p>As many of you will remember, at the end of each academic year we pause for a couple of hours in the
                    afternoon to look at all the positives and your achievements over this year with a show case. Like
                    last year it's a bit of fun and a chance to see what everyone has been doing.</p>

                <p>We can now confirm that we will have the showcase on the same day as Robot Wars - Wednesday April
                    22nd!</p>

                <p>No stress involved! Everyone is invited and asked to attend - even if you're not normally in class
                    There will be some retro games as well as other things to see.</p>

                <p>All students and staff to gather in Lecture Theatre 1 for the awards ceremony to recognise your work.
                    From each class there will be:</p>

                <p>
                    <li>A class medal winner</li>
                    <li>One or more Commendations</li>
                </p>

                <p>After the awards we will return to the Computing Corridor to show some of our work and see what
                    others in the department have been doing! Remember that the showcase is to demo the work and
                    projects you've completed, and there are no stand up presentations, just a chance to look around and
                    see what we've all been doing . It's a lighter afternoon to enjoy away from completing those last
                    assessments!</p>

                <p>Full details and timings will be posted soon!</p>
            </div>
        </div>
    </div>

    <div class="columns" id="font">
        <img src="images/pizza.jpg" alt="Pizza with Principals exhibition poster"
            class="event-images">
        <div class="text-container">
            <h2>Pizza with Principals🍕</h2>
            <h3>Time: Tuesday 31st March</h3>
            <h4>Location: Main Atrium</h4>
            <button id="myBtn4" class="button auth-submit">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal4" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal4">&times;</span>
                <p style="font-weight: bold;">Group – The Computing Department</p>
                <p>Today there is a Pizza with the Principals taking place outside of the thrive shop from 12pm until 2pm.  If you are not in class you are welcome to come along and get involved.  This will include conversations around the new campuses that are proposed in Dundee so a good chance to ask questions and share your views!</p>
            </div>
        </div>
    </div>
</div>

<?php
Components::pageFooter();

?>