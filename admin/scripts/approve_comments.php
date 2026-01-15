<?php
    include("db.php");
    $id = $db -> real_escape_string($_POST['id']);
    $db -> query("UPDATE comments SET status=1 WHERE id='$id'");
?>  