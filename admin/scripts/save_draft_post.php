<?php
    include("db.php");
    
    $title = $db -> real_escape_string($_POST['postTitle']);
    $description = $db -> real_escape_string($_POST['postDescription']);
    $author = $db -> real_escape_string($_POST['postAuthor']);
    $categoryName = $db -> real_escape_string($_POST['postCategory']);
    $tags = $db -> real_escape_string($_POST['postTags']);
    $content = $db -> real_escape_string($_POST['postContent']);

    // Fetch category id corresponding to category name
     $categoryID = $db -> query("SELECT id FROM categories WHERE category='$categoryName'") -> fetch_assoc()['id'];

    if(isset($_POST['postID'])){
        $postID = $db -> real_escape_string($_POST['postID']);
        $db -> query("UPDATE posts SET title='$title', description='$description',  category='$categoryID', date=NOW(),author='$author', content='$content', keywords='$tags', status=0 WHERE id='$postID'");
    } else {
        $db -> query("INSERT INTO posts (title, description, category, date, author, content, keywords, status) VALUES ('$title', '$description', '$categoryID', NOW(), '$author', '$content', '$tags', 0)");
        echo $db -> insert_id;
    }
?>