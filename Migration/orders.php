<?php
class OrderMigration {
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function up() 
    {
        $sql = "CREATE TABLE IF NOT EXISTS orders (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            customer_name VARCHAR(100) NOT NULL,
            status VARCHAR(50) NOT NULL,
            total_price DECIMAL(10,2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";

        if ($this->conn->query($sql) === TRUE) {
            echo " Table 'orders' created successfully.<br>";
        } else {
            echo " Error creating table: " . $this->conn->error;
        }
    }

    public function down() 
    {
        $sql = "DROP TABLE IF EXISTS orders";
        if ($this->conn->query($sql) === TRUE) {
            echo " Table 'orders' dropped successfully.<br>";
        } else {
            echo " Error dropping table: " . $this->conn->error;
        }
    }
}

?>