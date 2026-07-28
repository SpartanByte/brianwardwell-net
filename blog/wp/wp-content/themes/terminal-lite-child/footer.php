<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package Terminal Lite
 */
?>

	<div class="copyright-wrapper">
        	<div class="inner">
                <div class="copyright">
                	<div id="footer-brand">
                	<h3>Today is: <script>
					
								// Array of day names
								var dayNames = new Array()
								dayNames[0] = "Sunday"
								dayNames[1] = "Monday"
								dayNames[2] = "Tuesday"
								dayNames[3] = "Wednesday"
								dayNames[4] = "Thursday"
								dayNames[5] = "Friday"
								dayNames[6] = "Saturday"
	
								// Array of month Names
								var monthNames = new Array()
								monthNames[0] = "January"
								monthNames[1] = "February"
								monthNames[2] = "March"
								monthNames[3] = "April"
								monthNames[4] = "May"
								monthNames[5] = "June"
								monthNames[6] = "July"
								monthNames[7] = "August"
								monthNames[8] = "September"
								monthNames[9] = "October"
								monthNames[10] = "November"
								monthNames[11] = "December"
	
								// Elements of Date object assigned to variables
								var now = new Date()
			  	  				var day = now.getDay()
								var month = now.getMonth()
								var year = now.getFullYear()
								var date = now.getDate()
	
								document.write(dayNames[day] + " - " + monthNames[month] + " " + date + ", " + year)
						</script></h3>
                    	<h4><?php printf(  __( 'Brian Wardwell | West Fargo, ND | <a href="mailto:brianwardwell@brianwardwell.com">brianwardwell@brianwardwell.com</a> | Business Phone: (701) 936-9585' ), 
                    			get_bloginfo( 'name' ), date_i18n( 'Y' ), __('Powered by WordPress','terminal-lite') ); ?></h4>   
                    			
                    	</div><!-- end of #footer-brand -->             
                </div><!-- copyright --><div class="clear"></div>         
            </div><!-- inner -->
        </div>
    </div>
<?php wp_footer(); ?>
</body>
</html>