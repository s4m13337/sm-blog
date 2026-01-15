<?php

    // Check user login
    session_start();
    if(!isset($_SESSION['username'])){
        header("Location:login.php?error=no_login");
        exit();
    }

    $page = "comments";
    include("includes/header.php")
?>

  <body>
    <!-- Topbar -->
    <?php include("includes/topbar.php");?>
    <div class="container-fluid">
      <div class="row">
        <!-- Sidebar -->`
        <?php include("includes/sidebar.php"); ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
          <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Comments</h1>
          </div>
          <h2>Pending comments</h2>
          <div class="table-responsive" id="pendingComments"></div>
          <hr>
          <h2>Approved comments</h2>
          <div class="table-responsive" id="approvedComments"></div>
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
            $("#pendingComments").load("scripts/read_pending_comments.php")
            $("#approvedComments").load("scripts/read_approved_comments.php")
            $(document).on("click",".approve",function(){
                var id = $(this).attr("id")
                $.ajax({
                    url: "scripts/approve_comments.php",
                    type: "POST",
                    data: {id: id},
                    success: function(d){
                        $("#pendingComments").load("scripts/read_pending_comments.php")
                        $("#approvedComments").load("scripts/read_approved_comments.php")
                    }
                })
            })
        })
    </script>
  </body>
</html>
