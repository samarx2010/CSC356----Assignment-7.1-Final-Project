<?php
// typically when working with the session, session start function call should be at the beginning of the page; at a minimum it needs to be before any HTML code
session_start();

// in this PHP code chunk, we will check to see if the form has been submitted
// if so, compare the form inputs to tbluser in the mariadb
// set up a message variable to indicate login success or failure
$message = "";

// check to see if the form was submitted
if($_SERVER['REQUEST_METHOD'] == 'POST'){
// include the database connection file here
require_once 'DeathNoteDBConnection.php';


//variable to hold the first name
$firstname = $_POST['txtFirstName'];
// variable to hold the last name
$lastname = $_POST['txtLastName'];

//create database for death note in admin area DO THIS ON SATURDAY
// query the database for a match of the username and password in tbluser
$sql = "SELECT FirstName, nameID FROM tblfullname WHERE FirstName = '$firstname' AND LastName = '$lastname'";


// run the query
$result = mysqli_query(mysql: $db_conn, query: $sql);

//convert the query result into an array
$arrUser = mysqli_fetch_array(result: $result);

// check to see if the user logged in correctly
if (isset($arrUser)){
//$message = "Login succeeded";

// set up a session variable to indicate the user has sucessfully logged in
$_SESSION['firstname'] = $firstname;

// add in a redirect to the intranet page
header(header: "Location: MarkedForDeath.php");

}
else{
    // be intentionally vaque with login error messages
    // the "user" might be a bot or hacker - don't give them too much info!
$message = "Nothing was found. Please try again.";

$_SESSION['firstname'] = "";
}
}


?>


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
<h2>Enter your First Name and Last Name in the fields below:</h2>

<div id="divMessage" class="error"></div> <!-- Error message line goes here -->

<!-- Link to function in Javascript file for the form -->
<form name="frmLogin" id="frmLogin" method="post" action="DeathNoteCheck.php" onsubmit="return validateForm();"> <!-- Form validation clause if fields are empty -->

   <!-- First Name input --> 
<div>
    <label for="txtFirstName">First Name:</label>
    <input type="text" id="txtFirstName" name="txtFirstName">

    </div>
 
    <!--Last Name input -->
    <div>
    <label for="txtLastName">Last Name:</label>
    <input type="text" id="txtLastName" name="txtLastName">
    </div>

    <!-- add the button to submit the form and see if name is in the Death Note -->
     <div>
    <button type="submit">Are You Marked for Death?</button>
     </div>
</form>


</main>



</body>
<!-- Footer for copyright information -->
<footer role="contentinfo" class="site-footer">
  <p>© Death Note. 2025. All rights reserved to Respectful Owners.</p>
</footer>
</html>