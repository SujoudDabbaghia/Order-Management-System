<?php
require_once __DIR__ . '/../../Controllers/OrderController.php';

$conn = Database::getInstance()->getConnection();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Orders</title>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md"><br>
            <a href="create.php" class="btn btn-primary" style="width: 100%;font-size:20px;">Add</a><br><br>

            <table class="table table-hover table-responsive table-primary" style="width:80%;margin:auto;font-size:20px;">
                <thead class="table-warning">
                    <tr>
                        <th>#</th>
                        <th>Name Customer</th>
                        <th>Status</th>
                        <th>Total Price</th>
                        <th>Created_at</th>
                        <th>Edit</th>
                        <th>Delete</th>
                        <th>Show Details</th>
                    </tr>
                </thead>  
                <tbody>
                <?php
                    $query = mysqli_query($conn,"SELECT * FROM `orders`");
                    while($row = mysqli_fetch_array($query)){
                ?>
                  <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['customer_name']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['total_price']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                        <td><a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-success">Edit</a></td>
                        <td><a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Do you want to delete?')" class="btn btn-danger">Delete</a></td>
                        <td><a href="show.php?id=<?= $row['id'] ?>" class="btn btn-warning">Show Details</a></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table> 
        </div>
    </div>   
</div>
</body>
</html>
