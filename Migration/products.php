<?php
class ProductMigration {
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function up() 
    {
        $sql = "CREATE TABLE IF NOT EXISTS products (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name  VARCHAR(100) NOT NULL,                         
            description VARCHAR(1000) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            type ENUM('Digital','Physical') NOT NULL
        )";

        if ($this->conn->query($sql) === TRUE) {
            echo " Table 'products created successfully.<br>";
        } else {
            echo " Error creating table: " . $this->conn->error;
        } 
    }

    public function down() 
    {
        $sql = "DROP TABLE IF EXISTS products";
        if ($this->conn->query($sql) === TRUE) {
            echo " Table 'products' dropped successfully.<br>";
        } else {
            echo " Error dropping table: " . $this->conn->error;
        }
    }
}

?>