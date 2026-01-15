<?php
    $page = "posts";
    include("includes/config.php");
	include("includes/db.php"); 

     // Fetch single post based on post_id
     if(isset($_GET['post'])) {
        $post_id = $db -> real_escape_string($_GET['post']);
        $single_post = $db -> query("SELECT * FROM posts WHERE id=$post_id");
    }

    // Fetching approved comments for post based on post_id
    $comments = $db -> query("SELECT * FROM comments WHERE post='$post_id' AND status=1 ORDER BY date_time DESC");

    // Posting comments
    if(isset($_POST['post_comment'])){
        $username = $db -> real_escape_string($_POST['username']);
        $comment = $db -> real_escape_string($_POST['comment']);
        // Email is optional
        if(isset($_POST['email_id'])){
            $email_id = $db -> real_escape_string($_POST['email_id']);
        } else {
            $email_id = "";
        }
        $db -> query("INSERT INTO comments (username, email, comment, post, date_time) VALUES ('$username', '$email_id', '$comment', '$post_id', NOW())");
        header("Location: single.php?post=$post_id");
        exit();
    }

    // Include code containing html elements after call to header redirection
    include("includes/header.php");
    
?>
<body>
    <!-- Navbar -->
    <?php include("includes/navbar.php"); ?>
    <main class="container pt-4 pb-4">
        <div class="row g-5"> 
            <!-- Main content -->
            <div class="col-md-8">
                <!-- Blog post -->
                <?php if($single_post -> num_rows > 0) {
                    while($row = $single_post -> fetch_assoc()) { ?>
                    <div class="blog-post">
                        <div class="blog-post-head">
                            <h2 class="blog-post-title"><?php echo $row['title'];?></h2>
                            <p class="blog-post-meta text-secondary">Author: <?php echo $row['author'];?>, Date: <?php echo $row['date'];?></p>
                        </div>
                        <div class="blog-post-content">
                            <?php echo $row['content'];?> 
                        </div>
                        <hr>
                    </div>
                <?php } } ?> 
                <!-- Comment section -->
                <div class="blockquote"><?php echo $comments -> num_rows?> Comments</div>
                <div class="comment-area">
                    <form method="post">
                        <div class="form-group">
                            <label for="username">Name</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Enter name">
                        </div>
                        <div class="form-group">
                            <label for="email_id">Email address</label>
                            <input type="email" class="form-control" id="email_id" name="email_id" placeholder="Enter email">
                        </div>
                        <div class="form-group">
                            <label for="comment">Comment</label>
                            <textarea rows="10" class="form-control" id="comment" name="comment" placeholder="Type your comment here . . ."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" name="post_comment">Post comment</button>
                    </form>
                </div>
                <hr>
                <?php if($comments -> num_rows > 0) {
                    while($row = $comments -> fetch_assoc()) { ?>
                    <div class="comment">
                        <div class="comment-head">
                            <div class="row">
                                <div class="col-xs-2">
                                    <img src="images/avatar.png"  height="50" width= "50"/> 
                                </div>
                                <div class="col-xs-10 my-auto">
                                    <a href="#"><?php echo $row['username']; ?></a>
                                    <div class="text-secondary small"><?php echo $row['date_time']; ?></div>
                                </div>
                            </div> 
                        </div>
                        <?php echo $row['comment']; ?>
                    </div>
                <?php } } ?>
            </div>
            <!-- Sidebar -->
            <div class="col-md-4">
                <?php include("includes/sidebar.php"); ?>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <?php include("includes/footer.php"); ?>       
    <!-- Scripts -->
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.js"></script>  
</body>
</html>