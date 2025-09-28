<?php
require_once __DIR__ . '/../Migration/connectdb.php';

interface OrderRepositoryInterface {
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}

class OrderRepository implements OrderRepositoryInterface {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // جلب كل الطلبات
    public function all() {
        $result = mysqli_query($this->conn, "SELECT * FROM orders");
        if (!$result) {
            return false;
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // جلب طلب حسب ID
    public function find($id) {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM orders WHERE id = ?");
        if (!$stmt) return false;
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if (!$res) return false;
        return mysqli_fetch_assoc($res);
    }

    // إنشاء طلب جديد
    public function create(array $data) {

        $customer_name = isset($data['customer_name']) ? $data['customer_name'] : null;
        $status = isset($data['status']) ? $data['status'] : null;
        $total_price = isset($data['total_price']) ? $data['total_price'] : null;
        $created_at = isset($data['created_at']) ? $data['created_at'] : null; 

        if ($customer_name === null || $status === null || $total_price === null || $created_at === null) {
            return false; 
        }

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO orders (customer_name, status, total_price, created_at) VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) return false;

        mysqli_stmt_bind_param($stmt, "ssds", $customer_name, $status, $total_price, $created_at);
        $ok = mysqli_stmt_execute($stmt);

        if ($ok) {
            return mysqli_insert_id($this->conn); 
        }
        return false;
    }

    // تعديل طلب 
    public function update($id, array $data) {
        $customer_name = isset($data['customer_name']) ? $data['customer_name'] : null;
        $status = isset($data['status']) ? $data['status'] : null;
        $total_price = isset($data['total_price']) ? $data['total_price'] : null;
        $created_at = isset($data['created_at']) ? $data['created_at'] : null;

        if ($customer_name === null || $status === null || $total_price === null || $created_at === null) {
            return false;
        }

        $created_at = str_replace("T", " ", $created_at);

        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE orders SET customer_name = ?, status = ?, total_price = ?, created_at = ? WHERE id = ?"
        );
        
          mysqli_stmt_bind_param(
            $stmt,
            "ssdsi",
            $customer_name,
            $status,
            $total_price,
            $created_at,
            $id
        );

        return mysqli_stmt_execute($stmt);
    
    }

    // حذف طلب
    public function delete($id) {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM orders WHERE id = ?");
        if (!$stmt) return false;
        mysqli_stmt_bind_param($stmt, "i", $id);
        $ok = mysqli_stmt_execute($stmt);
        if ($ok) {
            return mysqli_stmt_affected_rows($stmt) > 0;
        }
        return false;
    }

    public function getOrdersAbove100(): array {
    $query = "SELECT * FROM orders WHERE total_price > 100";
    $result = mysqli_query($this->conn, $query);

    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }

    return $orders;
    }


}

?>
