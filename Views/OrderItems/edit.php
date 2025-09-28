<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Controllers/OrderItemController.php';
require_once __DIR__ . '/../../Repository/OrderItemRepo.php';

$conn = Database::getInstance()->getConnection();

$repository = new OrderItemRepository($conn);      
$controller = new OrderItemController($repository);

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
    <title>Edit OrderItem</title>
</head>
<body>
<div class= "container" style= "margin-top:2%;">
    <form method = "post" action = "update.php?id_edit=<?php echo $id ?>">
        <div class = "form-group">
        <div class = "mb-3 row">  
            <div class = "col-sm">
                  <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Order Id</label>
                  <input name= "order_id" type= "text" placeholder="Order Id" class= "form-control" id= "order_id" required value ="<?php echo $row ['order_id'] ?>">
               <br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Product Name</label><br>
              <input name= "product_name" type= "text" placeholder="Product Name" class= "from-control" id="product_name" required value ="<?php echo $row ['product_name'] ?>">
              <br><br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">quantity</label><br>
              <input name= "quantity" type= "text" placeholder="quantity" class= "from-control" id="quantity" required value ="<?php echo $row ['quantity'] ?>">
              <br><br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">price</label><br>
              <input name= "price" type= "number" placeholder="price" class= "from-control" id="price" required value ="<?php echo $row ['price'] ?>">
              <br><br>
             <input type= "submit"  value = "Update" class="btn btn-primary" name="update">
            </div>
       </div>
       </div>
   </form>
</div>
</body>
</html>