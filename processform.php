<!-- 
Author: Brian Wardwell
File: processform.php
Description: This file processes the user input information from "form.php" and emails it.
Last Updated: July 31st, 2015
Website: brianwardwell.com
-->

<?php include("includes/header.php"); ?>

<?php

	// EDIT THE 2 LINES BELOW AS REQUIRED
    $email_to = "brianwardwell79@gmail.com";
    $email_subject = "BrianWardwell.com Inquiry";

	// Getting user data from form.php
	$userName = $_POST['userName'];
	$userEmail = $_POST['userEmail'];
	$userCity = $_POST['userCity'];
	$userState = $_POST['userState'];
	$userInquiry = $_POST['userInquiry'];
	$userMessage = $_POST['userMessage'];

	$email_message = "Sent Information\n\n";
	$email_message .= "Sender's Name: ".$userName."\n";
    $email_message .= "Sendor's Email: ".$userEmail."\n";
 	$email_message .= "Sendor's City: ".$userCity."\n";
    $email_message .= "Sendor's State: ".$userState."\n";
 	$email_message .= "Reason For Message: ".$userInquiry."\n";
    $email_message .= "Sendor's Message: ".$userMessage."\n";
     
 
	// create email headers
	$headers = 'From: '.$userEmail."\r\n".
 
	'Reply-To: '.$userEmail."\r\n" .
 
	'X-Mailer: PHP/' . phpversion();
 
	@mail($email_to, $email_subject, $email_message, $headers);  

	print ("<h1>Thank You!</h1>");
	print ("<h3>Your form has been emailed</h3>");


?>

<?php include("includes/footer.php"); ?>