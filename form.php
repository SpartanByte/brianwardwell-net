<!---
	Author: Brian Wardwell
	File: form.php
	Description: This file displays the form to be processed by "processform.php"
	Website: brianwardwell.com
-->
<?php include("includes/header.php"); ?>
    <div class="mainContent">
      <h1>Contact</h1>
      <form method="post" action="processform.php">
      	<label>Your Name:</label><input type="text" name="userName"><br />
      	<label>Your Email Address:</label><input type="text" name="userEmail"><br />
      	<label>City:</label><input type="text" name="userCity">
      	<label>State:</label>
      		<select name="userState"><!-- User select list for US States -->
      			<option value="Alabama">Alabama</option>
      			<option value="Alaska">Alaska</option>
      			<option value="California">California</option>
      			<option value="Colorado">Colorado</option>
      			<option value="Connecticut">Connecticut</option>
      			<option value="Delaware">Delaware</option>
      			<option value="District of Columbia">District of Columbia</option>
      			<option value="Florida">Florida</option>
      			<option value="Georgia">Georgia</option>
      			<option value="Hawaii">Hawaii</option>
      			<option value="Idaho">Idaho</option>
      			<option value="Illinois">Illinois</option>
      			<option value="Indiana">Indiana</option>
      			<option value="Iowa">Iowa</option>
      			<option value="Kansas">Kansas</option>
      			<option value="Kentucky">Kentucky</option>
      			<option value="Lousiana">Louisiana</option>
      			<option value="Maine">Maine</option>
      			<option value="Maryland">Maryland</option>
      			<option value="Massachusetts">Massachusetts</option>
      			<option value="Michigan">Michigan</option>
      			<option value="Minnesota">Minnesota</option>
      			<option value="Mississippi">Mississippi</option>
      			<option value="Montana">Montana</option>
      			<option value="Nebraska">Nebraska</option>
      			<option value="Nevada">Nevada</option>
      			<option value="New Hampshire">New Hampshire</option>
      			<option value="New Jersey">New Jersey</option>
      			<option value="New Mexico">New Mexico</option>
      			<option value="New York">New York</option>
      			<option value="North Carolina">North Carolina</option>
      			<option value="North Dakota">North Dakota</option>
      			<option value="Ohio">Ohio</option>
      			<option value="Oklahoma">Oklahoma</option>
      			<option value="Oregon">Oregon</option>
      			<option value="Pennysylvania">Pennsylvania</option>
      			<option value="Rhode Island">Rhode Island</option>
      			<option value="South Carolina">South Carolina</option>
      			<option value="South Dakota">South Dakota</option>
      			<option value="Tennessee">Tennessee</option>
      			<option value="Texas">Texas</option>
      			<option value="Utah">Utah</option>
      			<option value="Vermont">Vermont</option>
      			<option value="Virginia">Virginia</option>
      			<option value="Washington">Washington</option>
      			<option value="West Virginia">West Virginia</option>
      			<option value="Wisconsin">Wisconsin</option>
      			<option value="Whyoming">Wyoming</option>
      		</select><br />
      	<label>Reason For Your Inquiry:</label>
      		<select name="userInquiry"><!-- User select list for "reason for emailing"-->
      			<option>Search Engine Optimization (SEO)</option>
      			<option>User Experience/User Interaction Design and Testing</option>
      			<option>Visual (Photoshop Composites, Vector/Logo, Animation Design)</option>
      			<option>Web Development</option>
      			<option>Web Programming Solutions</option>
      			<option>Other/General Inquiry</option>
      		</select><br />
      	<label>Your Message:</label><br /><textarea name="userMessage" cols="60" rows="5" wrap="type"></textarea>
      	<p><input type="submit" value="Submit Form"></p><!-- Submit -->
      	<p><input type="reset" value="Reset Form"></p><!-- Reset -->
      </form>
    </div>
<?php include("includes/footer.php"); ?>