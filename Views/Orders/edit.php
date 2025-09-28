<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Controllers/OrderController.php';

$conn = Database::getInstance()->getConnection();

$repo = new OrderRepository($conn);      
$service = new OrderService($repo);
$controller = new OrderController($service);

$id = $_GET['id'] ?? null;
if(!$id) 
{
    die("ID is required.");
}
$row = $controller->show((int)$id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Order</title>
</head>
<body>
<div class= "container" style= "margin-top:2%;">
    <form method = "post" action = "update.php?id_edit=<?php echo $id ?>">
        <div class = "form-group">
        <div class = "mb-3 row">  
            <div class = "col-sm">
                  <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Customer Name</label>
                  <input name= "customer_name" type= "text" placeholder="customer name" class= "form-control" id= "customer_name" required value ="<?php echo $row ['customer_name'] ?>">
               <br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Status</label><br>
                  <select name="status">
                    <option value="pending">Pending</option>
                    <option value="completed">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="completed">Cancelled</option>
                    <option value="completed">On Hold</option>
                  </select>
                <br><br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Total Price</label><br>
              <input name= "total_price" type= "text" placeholder="total price" class= "from-control" id="total_price" required value ="<?php echo $row ['total_price'] ?>">
              <br><br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Created_at</label><br>
              <input name= "created_at" type= "datetime-local" placeholder="created_at" class= "from-control" id="created_at" required value ="<?php echo $row ['created_at'] ?>">
              <br><br>

             <input type= "submit"  value = "Update" class="btn btn-primary" name="update">
            </div>
       </div>
       </div>
   </form>
</div>
</body>
</html>