<?php
    include("db.php");
    $categoryID = $db -> real_escape_string($_POST['id']);
    $db -> query("DELETE FROM categories WHERE id='$categoryID'");
    
    // Reset category to 0 in posts table
    $db -> query("UPDATE posts SET category='0' WHERE category='$categoryID'");
?>