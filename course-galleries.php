<?php
/**
 * Author: Brian Wardwell
 * File: index.php
 * Description: Opening page to website
 * Website: brianwardwell.com
 * Last Updated: July 21st, 2015
 */
?>
    <!-- header include (Preceeds #Container)-->
<?php include("includes/header.php"); ?>


    <div id="container">
        <h1>Galleries</h1>
        <div class="grid">
            <a href="photoshop-gallery.php"><img src="galleries/buttons/photoshopbutton.jpg" width="250" height="250"></a><br />
            <p><a href="photoshop-gallery.php">Photoshop</a></p>
        </div>

        <div class="grid">
            <a href="flash-gallery.php"><img src="galleries/buttons/flashbutton.jpg" width="250" height="250"></a><br />
            <p><a href="flash-gallery.php">Flash</a></p>
        </div>

        <div class="grid">
            <a href="css-gallery.php"><img src="galleries/buttons/cssbutton.jpg" width="250" height="250"></a><br />
            <p><a href="css-gallery.php">CSS</a></p>
        </div>

        <div class="grid">
            <a href="photography.html"><img src="galleries/buttons/photographybutton.jpg" width="250" height="250"></a><br />
            <p><a href="photography.html">Photography</a></p>
        </div>

        <hr>

    </div><!--- end of .container--->

    <!-- Footer Include (follows #container)-->
<?php include("includes/footer.php"); ?>