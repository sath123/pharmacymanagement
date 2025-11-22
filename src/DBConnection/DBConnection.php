<?php

namespace pharmacymanagement\src\DBConnection;

use PDO;
use PDOException;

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