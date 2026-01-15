<?php

    // Check user login
    session_start();
    if(!isset($_SESSION['username'])){
        header("Location:login.php?error=no_login");
        exit();
    }

    $page = "categories";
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
            <h1 class="h2">Categories</h1>
          </div>
          <form id="categoryForm">
              <div class="row p-4">
                  <div class="col-md-10">
                    <input type="text" name="categoryName" id="categoryName" class="form-control" placeholder="Enter new category name">
                  </div>
                  <div class="col-md-2">
                    <button id="addCategory" class="btn btn-primary" type="button"><span data-feather="plus"></span>Save</button>
                  </div>
              </div>     
          </form>
          <div id="output" class="table-responsive"></div>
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
            
            // Global variables to control editing mode and target id for editing
            var mode = "create"
            var id

            // Read categories table asynchronously after page is ready
            $("#output").load("scripts/read_categories.php") 
            
            // Function to add/update category asynchronously
            $("#addCategory").click(function(){
                if(mode == "create"){
                    $.ajax({
                        url:"scripts/create_categories.php",
                        type: "POST",
                        data: $("#categoryForm").serialize(),
                        success: function(d){
                            $("#output").load("scripts/read_categories.php")
                            $("#categoryForm")[0].reset()
                        }
                    })
                } else {
                    $.ajax({
                        url:"scripts/update_categories.php",
                        type: "POST",
                        data: $("#categoryForm").serialize() + "&id=" + id,
                        success: function(){
                            $("#output").load("scripts/read_categories.php")
                            $("#categoryForm")[0].reset()
                            mode = "create"
                        }
                    })
                }
            })

            // Function to update category asynchronously
            $(document).on("click", ".edit", function(){
                // Fetch the details of current row and move to input text box
                id = $(this).attr("id")
                var oldCategoryName = $("#category"+id).text()
                $("#categoryName").val([oldCategoryName]);
                $("#categoryName").focus()

                // Set mode to update to change function of Save button
                mode = "update"
            })
            
            // Function to delete category asynchronously
            $(document).on("click",".del", function(){
                var id = $(this).attr("id");
                $.ajax({
                    url: "scripts/delete_categories.php",
                    type: "POST",
                    data: {id: id},
                    success: function(d){
                        $("#output").load("scripts/read_categories.php")
                    } 
                })
            })
        })
    </script>
  </body>
</html>