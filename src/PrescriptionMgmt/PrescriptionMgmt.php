<?php

namespace pharmacymanagement\src\PrescriptionMgmt;

use pharmacymanagement\src\DBConnection\DBConnection;

class PrescriptionMgmt {
    

    public function addPrescription($person_name, $product_name, $no_of_strip, $no_of_tablet) {

        try{
            echo "Adding Prescription...\n";
            $conn = DBConnection::getInstance();
            $stmt = $conn->prepare("INSERT INTO prescription (person_name,product_name, no_of_strip,nooftablets,created_dt,updated_dt) 
            VALUES (:person_name, :product_name, :no_of_strip, :nooftablets, :created_dt, :updated_dt)");
            $stmt->bindParam(':person_name', $person_name);
            $stmt->bindParam(':product_name', $product_name);
            $stmt->bindParam(':no_of_strip', $no_of_strip);
            $stmt->bindParam(':nooftablets', $no_of_tablet);        
            $stmt->bindParam(':created_dt', date('Y-m-d H:i:s'));
            $stmt->bindParam(':updated_dt', date('Y-m-d H:i:s'));   
            return $stmt->execute();
        }catch(\Exception $e){
            echo "Error adding prescription: " . $e->getMessage();
            return false;
        }
        
    }
}
