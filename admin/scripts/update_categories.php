<?php
    include("db.php");
    $categoryName = $db -> real_escape_string($_POST['categoryName']);
    $id = $db -> real_escape_string($_POST['id']);
    $db -> query("UPDATE categories SET category='$categoryName' WHERE id='$id'");
?>