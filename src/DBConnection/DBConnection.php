<?php

namespace pharmacymanagement\src\DBConnection;

use PDO;
use PDOException;

/*
class DBConnection {
    private $host = "localhost";
    private $db_name = "pharmacymanagement";
    private $username = "sath";     
    private $password = "usrpwd";
    public $conn;
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
*/

class DBConnection {
    private static $instance = null;

    public static function getInstance(){
        if (self::$instance === null){
            $driver = "mysql:host=localhost;dbname=pharmacymanagement";
            $usr = "sath";
            $pwd = "usrpwd";

            try{
                self::$instance = new PDO($driver, $usr, $pwd);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }catch (PDOException $e){
                echo "Connection error: " . $e->getMessage();
            }            
        }
        return self::$instance;
    }
}

// test
/*$conn = DBConnection::getInstance();
if ($conn) {
    echo "Database connection established successfully.";
    $stmt = $conn->query("SELECT * FROM product");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "Product ID: " . $row['id'] . " - Name: " . $row['name'] . "\n";
    }

} else {
    echo "Failed to connect to the database.";
}*/