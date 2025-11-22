<?php

namespace pharmacymanagement\src\productMgmt;

use pharmacymanagement\src\DBConnection\DBConnection;



class ProductMgmt {
    // Product management related methods will go here

    public function addProduct($product_name, $batch_no, $manufacture_dt, $expiry_dt, $price) {

        try{
            echo "Adding Product...\n";
            $conn = DBConnection::getInstance();
            $stmt = $conn->prepare("INSERT INTO product (product_name,batch_no, Manufacture_dt,Experiy_dt,MRP,created_dt,updated_dt) 
            VALUES (:product_name, :batch_no, :Manufacture_dt, :Experiy_dt, :MRP, :created_dt, :updated_dt)");
            $stmt->bindParam(':product_name', $product_name);
            $stmt->bindParam(':batch_no', $batch_no);
            $stmt->bindParam(':Manufacture_dt', $manufacture_dt);
            $stmt->bindParam(':Experiy_dt', $expiry_dt);
            $stmt->bindParam(':MRP', $price);
            $stmt->bindParam(':created_dt', date('Y-m-d H:i:s'));
            $stmt->bindParam(':updated_dt', date('Y-m-d H:i:s'));   
            return $stmt->execute();
        }  catch(\Exception $e){
            echo "Error adding product: " . $e->getMessage();
            return false;
        }
    }


    
}
