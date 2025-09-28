<?php
require_once __DIR__ . '/../Migration/connectdb.php';

interface ProductRepositoryInterface {
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}

class ProductRepository implements ProductRepositoryInterface {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

  
    public function all() {
        $result = mysqli_query($this->conn, "SELECT * FROM Products");
        if (!$result) {
            return false;
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

   
    public function find($id) {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM Products WHERE id = ?");
        if (!$stmt) return false;
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if (!$res) return false;
        return mysqli_fetch_assoc($res);
    }


    public function create(array $data) {

        $name = isset($data['name']) ? $data['name'] : null;
        $description = isset($data['description']) ? $data['description'] : null;
        $price = isset($data['price']) ? $data['price'] : null;
        $type = isset($data['type']) ? $data['type'] : null; 

        if ($name === null || $description === null || $price === null || $type === null) {
            return false; 
        }

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO Products (name, description, price, type) VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) return false;

        mysqli_stmt_bind_param($stmt, "ssds", $name, $description, $price, $type);
        $ok = mysqli_stmt_execute($stmt);

        if ($ok) {
            return mysqli_insert_id($this->conn); 
        }
        return false;
    }

    
    public function update($id, array $data) {
        $name = isset($data['name']) ? $data['name'] : null;
        $description = isset($data['description']) ? $data['description'] : null;
        $price = isset($data['price']) ? $data['price'] : null;
        $type = isset($data['type']) ? $data['type'] : null;

        if ($name === null || $description === null || $price === null || $type === null) {
            return false;
        }

        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE Products SET name = ?, description = ?, price = ?, type = ? WHERE id = ?"
        );
        
          mysqli_stmt_bind_param(
            $stmt,
            "ssdsi",
            $name,
            $description,
            $price,
            $type,
            $id
        );

        return mysqli_stmt_execute($stmt);
    
    }

  
    public function delete($id) {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM Products WHERE id = ?");
        if (!$stmt) return false;
        mysqli_stmt_bind_param($stmt, "i", $id);
        $ok = mysqli_stmt_execute($stmt);
        if ($ok) {
            return mysqli_stmt_affected_rows($stmt) > 0;
        }
        return false;
    }

  public function getOrderItemByProductId($productId)
{
    $product = $this->find($productId);
    if (!$product) return ['quantity' => 0];

    $stmt = mysqli_prepare(
        $this->conn,
        "SELECT SUM(quantity) as quantity FROM order_items WHERE `product_name` = ?"
    );
    mysqli_stmt_bind_param($stmt, "s", $product['name']); 
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res);
}


}
?>
