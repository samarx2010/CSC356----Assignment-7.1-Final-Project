<!DOCTYPE html> <!-- Standard HTML header -->
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- link to the global css file -->
 <link rel="stylesheet" href="DeathNoteCSS.css">
  <!-- link to the JavaScript external .js file -->
  <script src="DeathNoteJavaScript.js"></script>
 <!-- link to the global font used on all pages -->
 <link rel="preconnect" href="https://fonts.googleapis.com"> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <?php include "DeathNoteMenu.php"; ?> <!-- PHP menu navigator linked here -->
    <img src="Death Note Logo Banner.png" alt="Scenic banner" class="banner-img">
    <img src="Death Note Skull.png" alt="Centered image" class="centered-img">
</header>
<!-- Link to global Jquery file -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // animate navigation bar functions
$(document).ready(function() {
    // Select the navigation links
    $('nav a').hover(
        // Function for mouseenter (hover in)
        function() {
            $(this).stop().animate({ // Use .stop() to prevent animation queuing issues
                'font-size': '50px', // Animate font size
                'opacity': '0.7'     // Animate opacity
            }, 300); // Animation duration in milliseconds
        },
        // Function for mouseleave (hover out)
        function() {
            $(this).stop().animate({
                'font-size': '30px', // Animate back to original size
                'opacity': '1.0'
            }, 300);
        }
    );
});

</script>
<main>
<h1>About the Death Note</h1>
<!-- text explaining the Death Note -->
<p><strong>The purpose of Death Notes are to take human lives, thereby increasing the lifespan of the Shinigami who uses it.</strong></p>
<p>There are many rules governing how the Death Note can be used, though the most pivotal rule is simply that:</p>
<p><strong>"The human whose name is written in this note shall die."</strong></p>
<img src = "Blood Splatter.png" /> <!-- html relative path to local image on my computer -->
<p>The King of Death is the one who makes and controls the rules of the Death Note, and he is able to make new rules as he sees fit.</p>
<p>A Death Note can be used by a human, though their lifespans do not increase by doing so. 
<p>Historically, humans have either killed other humans with the Death Notes or ended up burning and therefore destroying the Death Note for any number of reasons.</p> 
<p>Ryuk is the first rogue Shinigami shown in the series, though it is stated early on that there have been Death Notes dropped in the human world before.</p>
</main>

</body>
<!-- Footer information -->
<footer role="contentinfo" class="site-footer">
  <p>© Death Note. 2025. All rights reserved to Respectful Owners.</p>
</footer>
</html> <!-- End of HTML file -->