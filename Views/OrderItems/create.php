<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Controllers/OrderItemController.php';

$conn = Database::getInstance()->getConnection();


$controller = new OrderItemController(new OrderItemRepository($conn));


if(isset($_POST['create_orderItem'])) {
    $controller->store($_POST); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Add new OrderItem</title>
</head>
<body>
<div class= "container" style= "margin-top:2%;">
    <form method = "post">
        <div class = "form-group">
        <div class = "mb-3 row">  
            <div class = "col-sm">
                  <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Order Id</label>
                  <input name= "order_id" type= "number" placeholder="Order Id" class= "form-control" id= "order_id" aria-describedby= "emailHelp"required >
               <br>
                  <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Produc Name</label><br>
                  <input name= "product_name" type= "text" placeholder="Product Name" class= "from-control" id="product_name" aria-describedby= "emailHelp"required >
              <br><br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Quantity</label><br>
                  <input name= "quantity" type= "text" placeholder="Quantity" class= "from-control" id="quantity" aria-describedby= "emailHelp"required >
              <br><br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Price</label><br>
              <input name="price" type="number" placeholder="Price" class="form-control" id="price" required>
              <br><br>
                <input type= "submit"  value = "Add" class="btn btn-primary" name="create_orderItem">

            </div>
       </div>
       </div>
   </form>
</div>

</body>
</html>