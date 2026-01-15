<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Soumya Sambeet Mohapatra">
    <meta name="generator" content="Hugo 0.83.1">
    <title>
      SamHub | Admin Panel
    </title>
    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="css/dashboard.css" rel="stylesheet">
    <?php if($page == "write_posts") { ?>
      <script src="js/tinymce/tinymce.min.js"></script>
      <script type="text/javascript">
        tinymce.init({
          selector: 'textarea'
        });
    </script>
    <?php } ?>
  </head>