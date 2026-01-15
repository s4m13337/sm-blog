<?php
    include("db.php");
    $categoryName = $db -> real_escape_string($_POST['categoryName']);
    if($db -> query("INSERT INTO categories (category) values ('$categoryName')")){
        echo "Data written successfully";
    }
?>