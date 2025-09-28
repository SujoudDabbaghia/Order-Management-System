<?php
require_once __DIR__ . '/../../Controllers/ProductController.php';

$conn = Database::getInstance()->getConnection();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Products</title>
</head>
<body>
    <div class ="container">
        <div class ="row">
            <div class ="col-md"><br>
                 <a href="create.php" class="btn btn-primary" style="width: 100%;font-size:20px;">Add</a><br><br>
                 
                 <table class= "table table-hover table-responsive table-primary" style="width:400px;margin:auto;font-size:20px;">
                   <thead class = table-warning>
                      <tr>
                          <th scope= "col">#</th>
                          <th scope= "col">Name</th>
                          <th scope= "col">Description</th>
                          <th scope= "col">Price</th>
                          <th scope= "col">Type</th>
                          <th scope= "col">Total Product Price</th>
                          <th scope= "col">Edit</th>
                          <th scope= "col">Delete</th>
                          <th scope= "col">Show Details</th>
                      </tr>
                   </thead>  
                   <tbody>
                
                    <?php
                    $query = mysqli_query($conn,"SELECT * FROM `products`");
        while($row = mysqli_fetch_assoc($query)) {
            $orderItems = mysqli_query(
                $conn,
                "SELECT SUM(quantity) as total_qty FROM order_items WHERE product_name='" . mysqli_real_escape_string($conn, $row['name']) . "'"
            );
           $orderItem = mysqli_fetch_assoc($orderItems);
        
            $total_qty = $orderItem['total_qty'] ?? 0;
            $row['total_price'] = $row['price'] * $total_qty;
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['type']; ?></td>
            <td><?php echo $row['total_price']; ?></td>
            <td><a href="edit.php?id=<?php echo $row['id']?>" class="btn btn-success">Edit</a></td>
            <td><a onclick='return confirm("Do you want to delete?")' href="delete.php?id=<?php echo $row['id']?>" class="btn btn-danger">Delete</a></td>
            <td><a href="show.php?id=<?= $row['id'] ?>&total_price=<?= $row['total_price'] ?>" class="btn btn-warning">Show Details</a></td>
        </tr>
        <?php
}?>
        
        </tbody>
        </table> 
        </div>
       </div>   
    </div>
</body>
</html>  