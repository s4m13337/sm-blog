<?php

    // Check user login
    session_start();
    if(!isset($_SESSION['username'])){
        header("Location:login.php?error=no_login");
        exit();
    }

    $page = "write_posts";
    include("includes/config.php");
    include("includes/db.php");
    include("includes/header.php");
    $categories = $db -> query("SELECT * FROM categories");

    // If editing a post then get values to populate the form
    if(isset($_GET['post'])){
        $id = $db -> real_escape_string($_GET['post']);
        $post = $db -> query("SELECT * FROM posts where id='$id'") -> fetch_assoc();
    }
?>

  <body>
    <!-- Topbar -->
    <?php include("includes/topbar.php");?>
    <div class="container-fluid">
      <div class="row">
        <!-- Sidebar -->
        <?php include("includes/sidebar.php"); ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
          <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <div class="float-left">
            <h1 class="h2">Create Post</h1>
            </div>
            <div class="float-right">
                <button class="btn btn-secondary" id="saveDraft"><span data-feather="save"></span> Save draft</button>
                <button class="btn btn-success" id="publish" ><span data-feather="send"></span> Publish</button>
            </div>
          </div>
          <div class ="alert alert-success text-center" id="infoBox" style="display: none">Your changes have been saved successfully</div>
          <form id="postForm">
            <?php
                if(isset($post)){
                    echo "<input type='hidden' id='postID' name='postID' value='$id'>";
                }
            ?>
            <div class="mb-3">
                <label for="postTitle" class="form-label"><strong>Title</strong></label>
                <input type="text" class="form-control" id="postTitle" name="postTitle" value="<?php echo @$post['title'];?>">
            </div>
            <div class="mb-3">
                <label for="postDescription" class="form-label"><strong>Description</strong></label>
                <input type="text" class="form-control" id="postDescription" name="postDescription" value="<?php echo @$post['Description'];?>">
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="postAuthor" class="form-label"><strong>Author</strong></label>
                        <input type="text" class="form-control" id="postAuthor" name="postAuthor" value="<?php echo @$post['author'];?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="postCategory" class="form-label"><strong>Category</strong></label>
                        <select placeholder="Category" class="form-control" id="postCategory" name="postCategory">
                            <?php if($categories -> num_rows > 0){
                                while($row = $categories -> fetch_assoc()) { 
                                    $selected = ($row['id'] == $post['category']) ? "selected" : "" ?>
                                <option <?php echo $selected; ?>><?php echo $row['category']?></option>
                        <?php } }?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="postTags" class="form-label"><strong>Tags</strong></label>
                        <input type="text" class="form-control" id="postTags" name="postTags" value="<?php echo $post['keywords'];?>">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="postContent" class="form-label"><strong>Content</strong></label>
                <textarea rows="20" class="form-control" id="postContent" name="postContent"><?php echo @$post['content'];?></textarea>
            </div>
          </form>
        </main>
      </div>
    </div>
    <script src="js/bootstrap.js"></script>
    <!-- Feather icons -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script>
    <script>feather.replace()</script>
    <script src="js/jquery-3.6.0.min.js"></script>
    <script>
        function pageRedirect(url) {
            window.location.href = url
        }
        $(function(){

            $("#saveDraft").click(function(){
                tinyMCE.triggerSave() // Required to submit tinyMCE content via post
                $.ajax({
                    url: "scripts/save_draft_post.php",
                    type: "post",
                    data: $("#postForm").serialize(),
                    success: function(d){
                        if(d){
                                pageRedirect("write_post.php?post="+d)
                            } else {
                                $("#infoBox").fadeTo(2000, 500).slideUp(500, function(){
                                    $("#infoBox").slideUp(500);
                                });
                            }   
                    }
                })

            })

            $("#publish").click(function(){
                tinyMCE.triggerSave() // Required to submit tinyMCE content via post
                $.ajax({
                    url: "scripts/publish_post.php",
                    type: "post",
                    data: $("#postForm").serialize(),
                    success: function(){
                        pageRedirect("posts.php")
                    }
                })
            })
        }) 
    </script>
  </body>
</html>

