<?php
class OrderItemMigration {
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function up() 
    {
       $sql = "CREATE TABLE IF NOT EXISTS order_items (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            order_id INT UNSIGNED NOT NULL,
            product_name VARCHAR(100) NOT NULL,
            quantity INT NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
        )";



        if ($this->conn->query($sql) === TRUE) {
            echo " Table 'orderItems created successfully.<br>";
        } else {
            echo " Error creating table: " . $this->conn->error;
        } 
    }

    public function down() 
    {
        $sql = "DROP TABLE IF EXISTS orderItems";
        if ($this->conn->query($sql) === TRUE) {
            echo " Table 'orderItems' dropped successfully.<br>";
        } else {
            echo " Error dropping table: " . $this->conn->error;
        }
    }
}

?>