<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Controllers/ProductController.php';
require_once __DIR__ . '/../../Repository/ProductRepo.php';

$conn = Database::getInstance()->getConnection();

$repository = new ProductRepository($conn);      
$controller = new ProductController($repository);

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
    <title>Edit Product</title>
</head>
<body>
<div class= "container" style= "margin-top:2%;">
    <form method = "post" action = "update.php?id_edit=<?php echo $id ?>">
        <div class = "form-group">
        <div class = "mb-3 row">  
            <div class = "col-sm">
                  <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Name</label>
                  <input name= "name" type= "text" placeholder="name" class= "form-control" id= "name" required value ="<?php echo $row ['name'] ?>">
               <br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Description</label><br>
              <input name= "description" type= "text" placeholder="description" class= "from-control" id="description" required value ="<?php echo $row ['description'] ?>">
              <br><br>
              <label class = "col-sm-2  col-form-label" for= "exampleInputEmail">Price</label><br>
              <input name= "price" type= "number" placeholder="price" class= "from-control" id="price" required value ="<?php echo $row ['price'] ?>">
              <br><br>
              <label class="col-sm-2 col-form-label" for="type">Type</label><br>
                <select name="type" id="type" class="form-control" required>
                    <option value="Digital">Digital</option>
                    <option value="Physical">Physical</option>
                </select>
              <br><br>
             <label>Total</label>
            <input type="text" value="<?= $product['price'] * $orderItem['quantity'] ?>" readonly class="form-control">
            <br><br>
             <input type= "submit"  value = "Update" class="btn btn-primary" name="update">
            </div>
       </div>
       </div>
   </form>
</div>
</body>
</html>