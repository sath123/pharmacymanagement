<?php

namespace pharmacymanagement\src\SalesBillingMgmt;

use pharmacymanagement\src\DBConnection\DBConnection;


interface paymentMgmt  { 

    public function PayType($type);
}


class SalesBillingMgmt implements paymentMgmt {
   
    public function PayType($type) {        
        return $type;
    }
    
    public function addSalesBill($prescription_id,$amount, $discount,$total_amount,$payment_status,$payment_type) {
         
        $conn = DBConnection::getInstance();
        $stmt = $conn->prepare("INSERT INTO salesbill (prescription_id,amount, discount,total_amount,payment_status,payment_type,created_dt,updated_dt) 
        VALUES (:prescription_id, :amount, :discount, :total_amount,:payment_status,:payment_type, :created_dt, :updated_dt)");
        $stmt->bindParam(':prescription_id', $prescription_id);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':discount', $discount);
        $stmt->bindParam(':total_amount', $total_amount);  
        $stmt->bindParam(':payment_status', $payment_status);
        $stmt->bindParam(':payment_type', $this->PayType($payment_type));
        $stmt->bindParam(':created_dt', date('Y-m-d H:i:s'));
        $stmt->bindParam(':updated_dt', date('Y-m-d H:i:s'));   
        return $stmt->execute();
        
    }
}

