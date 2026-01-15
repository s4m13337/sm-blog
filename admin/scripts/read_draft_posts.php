<?php
    include("db.php");
    $results = $db -> query("SELECT posts.id, title, categories.category, date, author FROM posts JOIN categories ON posts.category=categories.id AND posts.status=0");
?>
<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Category</th>
            <th>Date</th>
            <th>Author</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if($results -> num_rows > 0){
            $i = 0;
            while($row = $results -> fetch_assoc()){ $i++; ?>
            <tr>
                <td><?php echo $i;?></td>
                <td><?php echo $row['title'];?></td>
                <td><?php echo $row['category'];?></td>
                <td><?php echo $row['date'];?></td>
                <td><?php echo $row['author'];?></td>
                <td>
                    <a href="write_post.php?post=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm edit">Edit</a>
                    <button type="button" id="<?php echo $row['id']; ?>" class="btn btn-danger btn-sm del">Discard</button>
                </td>
            </tr>
        <?php } } ?>
    </tbody>
</table>