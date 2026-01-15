<?php
    include("db.php");
    $results = $db -> query("SELECT comments.id, username, email, title, date_time, comment, comments.status FROM comments JOIN posts ON comments.post=posts.id AND comments.status=0");
?>
<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Username</th>
            <th>eMail</th>
            <th>Post</th>
            <th>Date & Time</th>
            <th>Comment</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if($results -> num_rows > 0){
            $i = 0;
            while($row = $results -> fetch_assoc()) { $i++; ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['date_time']; ?></td>
                <td><?php echo $row['comment']; ?></td>
                <td><button type="button" class="btn btn-success btn-sm approve" id="<?php echo $row['id'] ?>">Approve</button></td>
            </tr>
        <?php } } ?>
    </tbody>
</table>