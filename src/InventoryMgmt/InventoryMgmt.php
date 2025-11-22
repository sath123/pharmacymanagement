<?php 

namespace pharmacymanagement\src\InventoryMgmt;

use pharmacymanagement\src\DBConnection\DBConnection;


class InventoryMgmt {

    public $product_id;
    public $strip; 
    public $nooftablets;
    
    function __construct($product_id, $strip, $nooftablets) {
        $this->product_id = $product_id;
        $this->strip = $strip;
        $this->nooftablets = $nooftablets;
    }

    public function addInventory() {

        try{
            echo "Adding Inventory...\n";
            $conn = DBConnection::getInstance();
            $stmt = $conn->prepare("INSERT INTO  inventry (product_id,strip, nooftablets,created_dt,updated_dt) 
            VALUES (:product_id, :strip, :nooftablets,:created_dt, :updated_dt)");
            $stmt->bindParam(':product_id', $this->product_id);
            $stmt->bindParam(':strip', $this->strip);
            $stmt->bindParam(':nooftablets', $this->nooftablets);
            $stmt->bindParam(':created_dt', date('Y-m-d H:i:s'));
            $stmt->bindParam(':updated_dt', date('Y-m-d H:i:s'));   
            return $stmt->execute();
        }catch(\Exception $e){
            echo "Error adding inventory: " . $e->getMessage() . "\n";
            return false;
        }        
        
    }

    function __destruct()
    {
        echo "InventoryMgmt object for product ID {$this->product_id} is being destroyed.\n";
    }

}

