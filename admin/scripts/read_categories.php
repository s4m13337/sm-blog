<?php 
    include("db.php");
    $result = $db -> query("SELECT * FROM categories");
?>
<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Category name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if($result -> num_rows > 0){
            $i = 0;
            while($row = $result -> fetch_assoc()){ $i++; ?>
            <tr>
                <td><?php echo $i;?></td>
                <td id="<?php echo "category".$row['id']; ?>"><?php echo $row['category'];?></td>
                <td>
                    <button type="button" id="<?php echo $row['id']; ?>" class="btn btn-warning btn-sm edit">Edit</button>
                    <button type="button" id="<?php echo $row['id']; ?>" class="btn btn-danger btn-sm del">Delete</button>
                </td>
            </tr>
        <?php } } ?>
    </tbody>
</table>