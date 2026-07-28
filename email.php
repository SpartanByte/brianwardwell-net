<html>
<head>

<title>Successfully Sent!</title>
<link rel="stylesheet" type="text/css" href="css/upnavigation.css"><!--Link to main CSS styles -->
	<link rel="stylesheet" type="text/css" href="css/mainstyles.css">
</head>

<body>
	<!-- START OF NAVIGATION APPEARING AT THE BOTTOM LEFT -->
<ul id="upnav"><li><a href="index.html">Home</li></a><!-- BOTTOM "pull up" Navigation -->
	<li><a href="about.html">About Me</li></a>
	<li>
		<strong>My Work</strong>
			<ul>
				<li><a href="websites.html">Websites</li></a>
				<li><a href="academics.html">Academics</li></a><!-- .upnav li ul li appear above the topic when hovered -->
				<li><a href="course_galleries.html">Course Galleries</li></a>
				<li><a href="photography">Photography</li></a>
			</ul>
		</li>
		<li><a href="https://spartanbyte.wordpress.com/">Blog</li></a>
		<li><a href="contact.html">Contact</li></a>
	</ul>

	
	<div class="header">
			<h1 class="name">BRIAN WARDWELL</h1>
			<img class="logo" src="images/bwlogo2.png" height="150" width="150" title="Brian Wardwell">
			<h1 class="tagline">CREATIVE, INNOVATIVE WEB DEVELOPER WITH FOCUS ON 
			AESTHITICS, DETAIL, USER EXPERIENCE AND FUNCTIONALITY.</h1>
		
		</div><!---end of .header--->
<?php
	$firstName = $_POST['firstName'];
	$lastName = $_POST['lastName'];
	$email = $_POST['email'];
	$interest = $_POST['interest'];
	$subject = $_POST['subject'];
	$message = $_POST['message'];
	$mailTo = 'brianwardwell79@gmail.com';
	
	$headers  = 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	if (empty($firstName)) {
    echo 'This field is required';
	}
	if (empty($lastName)) {
    echo 'This field is required';
	}
	if (empty($email)) {
    echo 'This field is required';
	}
	if (empty($interest)) {
    echo 'This field is required';
	}
	if (empty($subject)) {
    echo 'This field is required';
	}
	if (empty($message)) {
    echo 'This field is required';
	} else {
		$combineInfo = $firstName + $lastName + $email + $interest;
		$sendMail = mail($headers, $mailTo, $combineInfo, $subject, $message);
		print('<p>Your email has been successfully sent</p>');
	}
	
?>
<a class="outlink" href="index.html">Click to return to home page.</a>

<div id="upfooter"><!-- Start of .upfooter styles -->
	<div id="footer-info"><!-- .footer-info which includes contact information -->
		<p>Visit: 
		<a href="https://www.minnesota.edu/programs_majors.php?prog_code=325#/" target="_blank">Web Development at Minnesota State Community and Technical 			College</a> 
		&copy; Brian Wardwell, February 27th 2015, Email: <a href="mailto:brianwardwell79@gmail.com">brianwardwell79@gmail.com</a></p>
    </div><!-- end of #footer-info -->
    <!-- .social styles, div includes all social media/networking icons-->
	<div class="social">
		<a href="https://www.facebook.com/briantwardwell"><img src="icons/facebook.png" width="50" height="50" alt="Facebook" title="Facebook Me"></a>
        <a href="https://twitter.com/brianwardwell"><img src="icons/twitter.png" width="50" height="50" alt="Twitter" title="Follow Me on Twitter"></a>
        <a href="mailto:brian_wardwell@my.minnesota.edu"><img src="icons/gmail.png" width="50" height="50" alt="Gmail" title="Send Me an Email"></a>
        <a href="https://www.linkedin.com/in/briantwardwell"><img src="icons/linkedin.png" width="50" height="50" alt="Linked In" title="Visit me on Linked In"></a>
        <a href="https://plus.google.com/u/0/113066056098265598170/posts/p/pub"><img src="icons/googleplus.png" width="50" height="50" alt="Google+" title="Follow Me on Google+"></a>
        <a href="https://spartanbyte.wordpress.com/"><img src="icons/wordpress.png" width="50" height="50" alt="Wordpress Blog" title="My Blog on Wordpress.com"></a>
	</div><!-- end of #social div -->

</div><!--- end of #upfooter div -->
</body>
</html>

<?php


			$message = '<html><body>';
			$message .= '<table rules="all" style="border-color: #666;" cellpadding="10">';
			$message .= "<tr style='background: #eee;'><td><strong>Name:</strong> </td><td>" . strip_tags($_POST['req-name']) . "</td></tr>";
			$message .= "<tr><td><strong>Email:</strong> </td><td>" . strip_tags($_POST['req-email']) . "</td></tr>";
			$message .= "<tr><td><strong>Type of Change:</strong> </td><td>" . strip_tags($_POST['typeOfChange']) . "</td></tr>";
			$message .= "<tr><td><strong>Urgency:</strong> </td><td>" . strip_tags($_POST['urgency']) . "</td></tr>";
			$message .= "<tr><td><strong>URL To Change (main):</strong> </td><td>" . $_POST['URL-main'] . "</td></tr>";
			$addURLS = $_POST['addURLS'];
			if (($addURLS) != '') {
			    $message .= "<tr><td><strong>URL To Change (additional):</strong> </td><td>" . strip_tags($addURLS) . "</td></tr>";
			}
			$curText = htmlentities($_POST['curText']);           
			if (($curText) != '') {
			    $message .= "<tr><td><strong>CURRENT Content:</strong> </td><td>" . $curText . "</td></tr>";
			}
			$message .= "<tr><td><strong>NEW Content:</strong> </td><td>" . htmlentities($_POST['newText']) . "</td></tr>";
			$message .= "</table>";
			$message .= "</body></html>";
			
			
			// Form Body
			<form id="contact-form" action="email.php" method="post">
				<!-- START OF CONTACT FORM: FIRST NAME, LAST NAME, EMAIL, SUBJECT, MESSAGE -->
			<ul>
				<li><h1>Contact</h1></li>
				<li><strong>All Fields Are Required</strong></li>
			<li><label for="firstName">First Name:</label>
			<input class="half-width" type="text" name="firstName">
				<label for="lastName">Last Name:</label>
			<input class="half-width" type="text" name="lastName"></li>
    
			<li><label for="email">Your Email Address:</label>
				<input class="half-width" type="text" name="email"></li>
    
			<li><label for="interest">What is your interest?</label>
			<select class="half-width" name="interest">
				<option value="Website Design & Development">Website Design & Development</option><!--Interest options--->
				<option value="UI & UX Design">UI & UX Design</option>
				<option value="Search Engine Optimization">Search Engine Optimization</option>
				<option value="Programming Solutions">Programming Solutions</option>
				<option value="Feedback">Feedback</option>
			</select></li>
        
			<li><label for="subject">Subject:</label>
			<input class="full-width" type="text" name="subject" value="Website Contact"></li>
    
			<li><label for="message">Message:</label>
			<textarea class="full-width" name="message"></textarea></li>
    
		<input type="submit" name="send" value="Send"><input type="reset" name="name" value="Reset">
    </ul>
</form>

		<form id="contact-form" action="send.php" method="post">
		<table>
			<th>Contact</th>
			<tr><td>Name:</td>
				<td><input type="text" size="40" name="userName" /></td></tr>
			<tr><td>Email:</td>
				<td><input type="text" size="40" name="userEmail" /></td></tr>
			<tr><td>Subject:</td>
				<td><input type="text" size="40" name="subject" /></td></tr>
			<tr><td>Interest:</td>
				<td><select class="half-width" name="userInterest" /></td>
					<option value="Website Design and Development">Website Design and Development</option>
					<option value="User Interface and User Experience Design">User Interface and User Experience Design</option>
					<option value="Programming Solution">Programming Solution</option>
					<option value="Feedback">Feedback</option>
				</select></tr>
			<tr><td>Message:</td>
				<td><input type="text" size="100" name="userMessage" /></td></tr>
			<tr><td><button value="Send Message"></button></td></tr>
		
		
		</table>
		</form>

?>






