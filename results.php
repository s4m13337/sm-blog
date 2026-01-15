<?php 
    $page = "posts";
    include("includes/config.php");
	include("includes/db.php");
    
    // Search results
    if(isset($_GET['search'])){
        $keyword = $db -> real_escape_string($_GET['search']);
        $posts = $db -> query("SELECT * FROM posts WHERE keywords LIKE '%$keyword%'");
    }

    // Include code containing html elements at last
    include("includes/header.php"); 
?>
<body>
    <!--- Navbar --->
    <?php include("includes/navbar.php"); ?>
    <main class="container pt-4 pb-4">
        <div class="row g-5"> 
            <!--- Main content --->
            <div class="col-md-8">
                <div class="blockquote">Search results for <?php echo htmlentities($keyword); ?> </div>
                <?php if($posts -> num_rows > 0) {
                    while($row = $posts -> fetch_assoc()) { ?>
                    <div class="blog-post">
                        <div class="blog-post-head">
                            <h2 class="blog-post-title"><a href="single.php?post=<?php echo $row['id'];?>"><?php echo $row['title'];?></a></h2>
                            <p class="blog-post-meta text-secondary">Author: <?php echo $row['author'];?>, Date: <?php echo $row['date'];?></p>
                        </div>
                        <div class="blog-post-content">
                            <?php echo substr($row['content'], 0, 10).' ...' ?> 
                            <a href="single.php?post=<?php echo $row['id'];?>" class="btn btn-secondary btn-sm">Read more</a>
                        </div>
                        <hr>
                    </div>
                <?php } } else{
                    echo "<p>No results found</p>";
                } ?> 
            </div>
            <!--- Sidebar --->
            <div class="col-md-4">
                <?php include("includes/sidebar.php"); ?>
            </div>
        </div>
    </main>
    <!--- Footer --->
    <?php include("includes/footer.php"); ?>
    
    <!--- Scripts --->
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.js"></script>  
</body>
</html>