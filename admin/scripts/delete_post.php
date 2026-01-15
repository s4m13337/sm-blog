<?
    include("db.php");
    $postID = $_POST['id'];
    $db -> query("DELETE FROM posts where id='$postID'");
?>