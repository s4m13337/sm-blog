<?php
    $categories = $db -> query("SELECT * FROM categories"); 
?>
<div class="p-4">
    <h4 class="fst-italic">Categories</h4>
    <ol class="list-unstyled mb-0">
        <?php if($categories -> num_rows > 0) {
            while($row = $categories -> fetch_assoc()) { ?>
        <li><a href="index.php?category=<?php echo $row['id'];?>"><?php echo $row['category']; ?></a></li>
        <?php } } ?>
    </ol>
</div>