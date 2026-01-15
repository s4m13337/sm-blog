<?php

    // Check user login
    session_start();
    if(!isset($_SESSION['username'])){
        header("Location:login.php?error=no_login");
        exit();
    }

    $page = "dashboard";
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
            <h1 class="h2">Dashboard</h1>
          </div>
          <h2>Dashboard under construction</h2>
          <div class="table-responsive">
            Control Panel v1.0 alpha
          </div>
        </main>
      </div>
    </div>
    <script src="js/bootstrap.js"></script>
    <!-- Feather icons -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script>
    <script>feather.replace()</script>
  </body>
</html>
