<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Controllers/ProductController.php';

$conn = Database::getInstance()->getConnection();


$controller = new ProductController(new ProductRepository($conn));


if(isset($_POST['create_product'])) {
    $controller->store($_POST); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Add new Product</title>
</head>
<body>
<div class= "container" style= "margin-top:2%;">
    <form method = "post">
        <div class = "form-group">
        <div class = "mb-3 row">  
            <div class = "col-sm">
                  <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Name</label>
                  <input name= "name" type= "text" placeholder="Name" class= "form-control" id= "name" aria-describedby= "emailHelp"required >
               <br>
                  <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Description</label><br>
                  <input name= "description" type= "text" placeholder="Description" class= "from-control" id="description" aria-describedby= "emailHelp"required >
              <br><br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Price</label><br>
              <input name="price" type="number" placeholder="Price" class="form-control" id="price" required>
              <br><br>
              <label class="col-sm-2 col-form-label" for="type">Type</label><br>
                <select name="type" id="type" class="form-control" required>
                    <option value="Digital">Digital</option>
                    <option value="Physical">Physical</option>
                </select>
              <br><br>
                <input type= "submit"  value = "Add" class="btn btn-primary" name="create_product">
              <br><br>
            </div>
       </div>
       </div>
   </form>
</div>

</body>
</html>