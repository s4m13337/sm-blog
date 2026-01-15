<?php 
    $page = "contact";
    //include("includes/config.php");
	//include("includes/db.php"); 

    // Check if category is set and retrieve category_id
    // This is required to filter posts based on category
    //if(isset($_GET['category'])) {
        // Set page variable to posts to highlight Post in navbar
        //$page = "posts";
        //$category_id = $db -> real_escape_string($_GET['category']);
        //$posts = $db -> query("SELECT * FROM posts WHERE category='$category_id'");
    //} else {
        //$posts = $db -> query("SELECT * FROM posts ORDER BY date DESC LIMIT 5");
    //}

    // Include code containing html elements at last
    include("includes/preamble.php");
?>
<body>
    <div class="container">
        <!-- title and navbar -->
        <?php include("includes/header.php"); ?>
        <!-- flex wrapper to expand content and push footer down -->
        <div class=flex-wrapper>
            <div class="content">
                <center>
                    <img src="assets/contact-qr.png">
                </center>
            </div>
            <!-- Footer -->
            <?php include("includes/footer.php"); ?>
        </div>
    </div>
    <!-- Scripts -->
</body>
</html>