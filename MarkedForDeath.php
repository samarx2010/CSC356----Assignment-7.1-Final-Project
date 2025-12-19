<?php
session_start();
// the user must be marked for death to see this page :

//if the user is not logged in, direct back to the login page
if ($_SESSION['firstname'] == ""){
// add in a redirect to the intranet page
header(header: "Location: DeathNoteCheck.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marked For Death</title>
    
<!-- link to the global css file -->
 <link rel="stylesheet" href="DeathNoteCSS.css">
  <!-- link to the JavaScript external .js file -->
  <script src="DeathNoteJavaScript.js"></script>
 <!-- link to the global font used on all pages -->
 <link rel="preconnect" href="https://fonts.googleapis.com"> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&display=swap" rel="stylesheet">
<!-- Link to global Jquery file -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
   <header>
   <?php include "DeathNoteMenu.php"; ?> <!-- PHP menu navigator linked here -->
    <img src="Death Note Logo Banner.png" alt="Scenic banner" class="banner-img">
    <img src="Death Note Skull.png" alt="Centered image" class="centered-img">
    <!-- Make image for marked for death page in photoshop and link here -->
    <img src="Marked for Death.png" alt="Centered image" class="centered-img">
</header>
<!-- Javascript Fetch Data for People who have died from the Death Note -->
 <div id="divData"></div>

<!-- Inline script function to fetch json data from DeathNoteData.php -->
<script>
// function to get our json data
async function fetchData(){
    try{
        // set up a response variable 
        let response = await fetch("DeathNoteData.php");

        // there was a problem with fetching the data
        if (!response.ok){
            // throw an error that we will then handle
            throw new Error(`Error: ${response.status} `);
        }
        let data = await response.json();
        displayData(data);
    }
    catch (error){
        // this is just for testing - don't display this kind of info in the console in a live website
        //console.error("Error with getting the data", error);
    }

}

//display the data on the page
function displayData(data){
// build a string of HTML characters
let  html = '';

for(let i=0; i<data.length; i++){
html += `<p>${data[i].name}: ${data[i].value}</p>`;

}

// add the string of formatted HTML to the div
document.getElementById("divData").innerHTML = html;

}

// fetching the data - after the DOM has loaded
window.addEventListener('DOMContentLoaded', fetchData);
</script>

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

<?php
echo "<br>";
echo "People who have died from the Death Note:<br>";
?>

<p><strong>Misa Amane Age: 24</strong></p>
<img src = "Misa Amane.png" /> <!-- html relative path to local image on my computer -->
<p>Cause of Death: Committed suicide by writing her own name in a piece of the Death Note after Light's death.</p>

<p><strong>L AKA: "Lawliet" Age: 25</strong></p>
<img src = "L.png" /> <!-- html relative path to local image on my computer -->
<p>Cause of Death: Died from a heart attack after Rem (a Shinigami) wrote his name to protect Light.</p>

</main>
    
</body>
<footer role="contentinfo" class="site-footer">
  <p>© Death Note. 2025. All rights reserved to Respectful Owners.</p>
</footer>
</html>