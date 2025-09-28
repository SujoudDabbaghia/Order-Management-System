<?php
require_once __DIR__ . '/../Migration/connectdb.php';

interface OrderItemRepositoryInterface {
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}

class OrderItemRepository implements OrderItemRepositoryInterface {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

  
    public function all() {
        $result = mysqli_query($this->conn, "SELECT * FROM order_items");
        if (!$result) {
            return false;
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

  
    public function find($id) {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM order_items WHERE id = ?");
        if (!$stmt) return false;
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if (!$res) return false;
        return mysqli_fetch_assoc($res);
    }

    public function create(array $data) {

        $order_id = isset($data['order_id']) ? $data['order_id'] : null;
        $product_name = isset($data['product_name']) ? $data['product_name'] : null;
        $quantity = isset($data['quantity']) ? $data['quantity'] : null;
        $price = isset($data['price']) ? $data['price'] : null; 

        if ($order_id === null || $product_name === null || $quantity === null || $price === null) {
            return false; 
        }

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO order_items (order_id, product_name, quantity, price) VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) return false;

        mysqli_stmt_bind_param($stmt, "ssds", $order_id, $product_name, $quantity, $price);
        $ok = mysqli_stmt_execute($stmt);

        if ($ok) {
            return mysqli_insert_id($this->conn); 
        }
        return false;
    }


    public function update($id, array $data) {
        $order_id = isset($data['order_id']) ? $data['order_id'] : null;
        $product_name = isset($data['product_name']) ? $data['product_name'] : null;
        $quantity = isset($data['quantity']) ? $data['quantity'] : null;
        $price = isset($data['price']) ? $data['price'] : null;

        if ($order_id === null || $product_name === null || $quantity === null || $price === null) {
            return false;
        }

        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE order_items SET order_id = ?, product_name = ?, quantity = ?, price = ? WHERE id = ?"
        );
        
          mysqli_stmt_bind_param(
            $stmt,
            "ssdsi",
            $order_id,
            $product_name,
            $quantity,
            $price,
            $id
        );

        return mysqli_stmt_execute($stmt);
    
    }

    
    public function delete($id) {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM order_items WHERE id = ?");
        if (!$stmt) return false;
        mysqli_stmt_bind_param($stmt, "i", $id);
        $ok = mysqli_stmt_execute($stmt);
        if ($ok) {
            return mysqli_stmt_affected_rows($stmt) > 0;
        }
        return false;
    }
}
?>
