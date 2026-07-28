

 <!--header include (Preceeds #Container)-->
<?php include("includes/header.php"); ?>


	   <div id="enter">
       <img src="/images/smile_antique.jpg" width="300" height="300">
        <h1>BRIAN WARDWELL</h1>
        <hr />
        <h4>CREATIVE, INNOVATIVE WEB DEVELOPER <br />WITH FOCUS ON
            AESTHETICS, USER EXPERIENCE AND FUNCTIONALITY.</h4>
        <?php echo ('<br/>'.'<h3>Note: This is an old profile for demo use. <a href="http://portfolio.brianwardwell.com/">View my new profile</a> (built in Laravel, Bootstrap, and JavaScript)'.'</h3>');  ?>
        <div class="enterbutton" ><a href="about.php">
        <h5>ENTER<br /></h5>
        </a></div><!-- end of .enterbutton div -->
        <?php $date = date('l jS \of F Y');
            echo ('<h3>'.$date.'</h3>');?>

    </div><!-- end of #enter div -->


<!--Footer Include (follows #container)-->

<?php 
    include("includes/footer.php"); 
?>