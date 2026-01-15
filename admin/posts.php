<?php

    // Check user login
    session_start();
    if(!isset($_SESSION['username'])){
        header("Location:login.php?error=no_login");
        exit();
    }

    $page = "posts";
    include("includes/header.php")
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
            <div class="float-left"><h1 class="h1">Posts</h1></div>
            <div class="float-right"><a class="btn btn-primary" href="write_post.php"><span data-feather="file-plus"></span> New Post</a></div>
          </div>
          <h3>Drafts</h3>
          <div class="table-responsive" id="draftPosts"></div>
          <h3>Published</h3>
          <div class="table-responsive" id="publishedPosts"></div>
        </main>
      </div>
    </div>
    <script src="js/bootstrap.js"></script>
    <!-- Feather icons -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script>
    <script>feather.replace()</script>
    <script src="js/jquery-3.6.0.min.js"></script>
    <script>
        $(function(){
            $("#draftPosts").load("scripts/read_draft_posts.php")
            $("#publishedPosts").load("scripts/read_published_posts.php")

            $(document).on("click",".del", function(){
                var id = $(this).attr("id");
                $.ajax({
                    url: "scripts/delete_post.php",
                    type: "POST",
                    data: {id: id},
                    success: function(){
                      $("#draftPosts").load("scripts/read_draft_posts.php")
                      $("#publishedPosts").load("scripts/read_published_posts.php")
                    } 
                })
            })
        })
    </script>
  </body>
</html>
