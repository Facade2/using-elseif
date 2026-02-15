<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Registration</title>
</head>
<body>
<h1>Registration Results</h1>

<?php // Script 6.7 - handle_reg6.php #6
/* This script receives seven values from register.html:
email, password, confirm, year, terms, color, submit */

ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!


//flag variable to track success:
$okay = true;


//validate the email address:
if (empty($_POST['email'])) {
	print '<p class="error">Please enter your email address. </p>';
	$okay = false;
}



//validate the password
if (empty($_POST ['password'])) {
	print '<p class="error">Please enter your password.</p>';
	$okay = false;
}


// Validate the year:
if ( is_numeric($_POST['year']) AND (strlen($_POST['year']) == 4) ) {

	// Check that they were born before 2026. or else there a time travaler
	if ($_POST['year'] < 2026) {
		$age = 2026 - $_POST['year']; // Calculate age this year.
	} else {
		print '<p class="error">Either you entered your birth year wrong or you come 
		from the future!</p>';
		$okay = false;
	} // End of 2nd conditional.
	
} else { // Else for 1st conditional.

	print '<p class="error">Please enter the year you were born as four digits.</p>';
	$okay = false;

} // End of 1st conditionla.

//validate the terms: 
if (!isset ($_POST['terms'])) {
	print '<p class="error">You must accept the terms.</p>';
	$okay = false;
}


//validate the colors:
if ($_POST['color'] =='red') {
	$color_type = 'primary';
} elseif ($_POST['color'] == 'yellow') {
	$color_type = 'primary';
} elseif ($_POST['color'] == 'green') {
	$color_type = 'secondary';
} elseif ($_POST['color'] == 'blue') {
	$color_type = 'primary';
} else {//PROBELM !! SOMEHITNG DIDNT GO AS PLANNED
	print '<p class="error">Please select your favorite color.</p>';
	$okay = false;
}


//if ther were no errors, print a success message:
if ($okay) {
	print '<p>You have successfully registered (but not really). </p>';
	print "<p>You will turn $age this year.</p>";
	print "<p>Your favorite color is a $color_type color.</p>";

	
}
?>	
</body>
</html>