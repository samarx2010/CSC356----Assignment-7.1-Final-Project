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
<h2>If you're here, why are you here? Do you suspect your name in the Death Note?</h2>
<h3>Learn more about the Death Note in the About The Death Note Tab.</h3>
<img src = "Death Note Book.png" /> <!-- html relative path to local image on my computer -->
</main>
</body>

<!-- footer text -->
<footer role="contentinfo" class="site-footer">
  <p>© Death Note. 2025. All rights reserved to Respectful Owners.</p>
</footer>
</html> <!-- End of HTML file -->