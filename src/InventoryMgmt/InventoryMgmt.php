<?php 

namespace pharmacymanagement\src\InventoryMgmt;

use pharmacymanagement\src\DBConnection\DBConnection;


class InventoryMgmt {
    
    function __construct() {
        // Constructor code can go here
    }

    public function addInventory($product_id, $strip, $nooftablets) {

        $conn = DBConnection::getInstance();
        $stmt = $conn->prepare("INSERT INTO  inventry (product_id,strip, nooftablets,created_dt,updated_dt) 
        VALUES (:product_id, :strip, :nooftablets,:created_dt, :updated_dt)");
        $stmt->bindParam(':product_id', $product_id);
        $stmt->bindParam(':strip', $strip);
        $stmt->bindParam(':nooftablets', $nooftablets);
        $stmt->bindParam(':created_dt', date('Y-m-d H:i:s'));
        $stmt->bindParam(':updated_dt', date('Y-m-d H:i:s'));   

        return $stmt->execute();
        
    }

}

