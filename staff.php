<?php
// Start the session.
session_start();

require "classes/components.php";

// Render the shared page header.
Components::pageHeader("Staff", ["main", $_SESSION["theme"] ?? "light"], []);
?>

<h1>Welcome to the staff page</h1>

<div class="row-staff" >
    <div class="columns-staff">
         <img src="images/Staff1.jpg"
            alt="Colin Jones" class="event-image">
        <div class="text-container-staff">
            <h2>Colin Jones</h2>
            <h3>Department Head</h3>
            <button id="myBtn1" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal1" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal1">&times;</span>
                <p>Info: Colin has over 15 years of leadership experience in tech education. He oversees all academic departments and ensures curriculum excellence.</p>

                <p>Roles: Strategic planning, faculty management, industry partnerships, budget oversight, and quality assurance.</p>

                <p>Hobbies: Chess, hiking, and reading historical biographies.</p>        
            </div>
        </div>
    </div>

    <div class="columns-staff">
         <img src="images/Staff2.jpg"
            alt="Josh Alexander" class="event-image">
        <div class="text-container-staff">
            <h2>Josh Alexander</h2>
            <h3>Head of Games Development</h3>
            <button id="myBtn2" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal2" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal2">&times;</span>
                <p>Info: Josh is a former indie game designer who led award-winning projects. He specializes in Unity and Unreal Engine pipelines.</p>

                <p>Roles: Leading game dev team, curriculum design, project mentoring, client collaborations, and playtest coordination.</p>

                <p>Hobbies: Speedrunning retro games, 3D printing miniatures, and board game design.</p>        
            </div>
        </div>
    </div>

    <div class="columns-staff">
         <img src="images/Staff3.jpg"
            alt="Sarah Smith" class="event-image">
        <div class="text-container-staff">
            <h2>Sarah Smith</h2>
            <h3>Games Development</h3>
            <button id="myBtn3" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal3" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal3">&times;</span>
                <p>Info: Sarah has worked on mobile game titles with millions of downloads. She is passionate about teaching coding through creative gameplay.</p>

                <p>Roles: Game programming lectures, student project supervision, asset integration, and cross-department collaboration.</p>

                <p>Hobbies: Pixel art, cosplay crafting, and indie game jams.</p>         
            </div>
        </div>
    </div>

    <div class="columns-staff">
         <img src="images/Staff4.jpg"
            alt="Chloe McCallum" class="event-image">
        <div class="text-container-staff">
            <h2>Chloe McCallum</h2>
            <h3>Head of Software Development</h3>
            <button id="myBtn4" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal4" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal4">&times;</span>
                <p>Info: Chloe previously led backend teams at a fintech startup. She advocates for agile methodologies and clean code practices.</p>

                <p>Roles: Software curriculum oversight, industry liaison, hackathon organization, and staff mentorship.</p>

                <p>Hobbies: Open-source contributions, rock climbing, and brewing kombucha.</p>   
            </div>
        </div>
    </div>

    <div class="columns-staff">
         <img src="images/Staff5.jpg"
            alt="Alan Buttler" class="event-image">
        <div class="text-container-staff">
            <h2>Alan Buttler</h2>
            <h3>Software Development</h3>
            <button id="myBtn5" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal5" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal5">&times;</span>
                <p>Info: Alan is a full-stack developer with expertise in cloud architecture and DevOps. He loves teaching practical problem-solving.</p>

                <p>Roles: Teaching web development, leading coding workshops, code review sessions, and student career prep.</p>

                <p>Hobbies: Drone racing, fantasy football, and learning piano.</p>    
            </div>
        </div>
    </div>

    <div class="columns-staff">
         <img src="images/Staff6.jpg"
            alt="Toby Elrick" class="event-image">
        <div class="text-container-staff">
            <h2>Toby Elrick</h2>
            <h3>Digital Design</h3>
            <button id="myBtn6" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal6" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal6">&times;</span>
                <p>Info: Toby blends graphic design with UX research. He has delivered branding for several creative agencies and non-profits.</p>

                <p>Roles: UI/UX instruction, design critique sessions, prototyping tools training, and portfolio development.</p>

                <p>Hobbies: Calligraphy, urban sketching, and vinyl record collecting.</p>        
            </div>
        </div>
    </div>

    <div class="columns-staff">
         <img src="images/Staff7.jpg"
            alt="David Johnson" class="event-image">
        <div class="text-container-staff">
            <h2>David Johnson</h2>
            <h3>Head of Cyber</h3>
            <button id="myBtn7" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal7" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal7">&times;</span>
                <p>Info: David is a certified ethical hacker and former security analyst. He leads cyber defense exercises and real-world simulations.</p>

                <p>Roles: Cybersecurity curriculum, penetration testing labs, incident response training, and security research.</p>

                <p>Hobbies: Capture The Flag competitions, lockpicking, and running marathons.</p>        
            </div>
        </div>
    </div>

    <div class="columns-staff">
         <img src="images/Staff8.jpg"
            alt="Lisa Connor" class="event-image">
        <div class="text-container-staff">
            <h2>Lisa Connor</h2>
            <h3>Cyber Security</h3>
            <button id="myBtn8" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal8" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal8">&times;</span>
                <p>Info: Lisa specializes in network defense and digital forensics. She has helped several SMEs strengthen their security posture.</p>

                <p>Roles: Teaching network security, risk assessment workshops, security tool training, and ethical hacking fundamentals.</p>

                <p>Hobbies: Cryptography puzzles, sci-fi novels, and escape rooms.</p>         
            </div>
        </div>
    </div>

     <div class="columns-staff">
         <img src="images/Staff9.jpg"
            alt="Sophie Turner" class="event-image">
        <div class="text-container-staff">
            <h2>Sophie Turner</h2>
            <h3>Ethical Hacking</h3>
            <button id="myBtn9" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal9" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal9">&times;</span>
                <p>Info: Sophie runs red-team exercises and vulnerability assessments. She is passionate about teaching offensive security techniques responsibly.</p>

                <p>Roles: Ethical hacking labs, social engineering simulations, bug bounty mentoring, and security tool development.</p>

                <p>Hobbies: Drone flying, competitive coding, and mystery podcasts.</p>          
            </div>
        </div>
    </div>

    <div class="columns-staff">
         <img src="images/Staff10.jpg"
            alt="Greg Shepard" class="event-image">
        <div class="text-container-staff">
            <h2>Greg Shepard</h2>
            <h3>Marketing</h3>
            <button id="myBtn10" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal10" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal10">&times;</span>
                <p>Info: Greg leads digital campaigns and brand strategy. He has a background in content marketing and SEO for education sectors.</p>

                <p>Roles: Social media strategy, event promotion, analytics reporting, student recruitment campaigns, and partnerships.</p>

                <p>Hobbies: Photography, cycling, and craft beer brewing.</p>          
            </div>
        </div>
    </div>

    <div class="columns-staff">
         <img src="images/Staff11.jpg"
            alt="Steven Davies" class="event-image">
        <div class="text-container-staff">
            <h2>Steven Davies</h2>
            <h3>Head of E-Sports</h3>
            <button id="myBtn11" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal11" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal11">&times;</span>
                <p>Info: Steven is a former competitive gamer and tournament organizer. He built the college e-sports program from ground up, focusing on teamwork and strategy.</p>

                <p>Roles: Coaching varsity teams, managing leagues, organizing live events, scouting talent, and streaming production.</p>

                <p>Hobbies: Fighting games, retro console modding, and anime conventions.</p>          
            </div>
        </div>
    </div>

    <div class="columns-staff">
         <img src="images/Staff12.jpg"
            alt="Bob Thomas" class="event-image">
        <div class="text-container-staff">
            <h2>Bob Thomas</h2>
            <h3>E-Sports</h3>
            <button id="myBtn12" class="button-staff auth-submit-staff">Read More...</button>
        </div>

        <!-- The Modal -->
        <div id="myModal12" class="modal">
            <div class="modal-content">
                <span class="close" data-close="myModal12">&times;</span>
                <p>Info: Bob focuses on player development and analysis. He helps students improve mechanical skills, game sense, and mental resilience.</p>

                <p>Roles: Individual coaching, VOD review, team synergy training, tournament logistics, and e-sports psychology workshops.</p>

                <p>Hobbies: Sim racing, table tennis, and streaming strategy games.</p>         
            </div>
        </div>
    </div>
</div>
<?php
Components::pageFooter();

?>

<!-- Department head x1, Cyber x2, Digital Design x1, Games x2, Software x2, Ethical Hacking x1, E-Sports x2, Marketing x1 -->

