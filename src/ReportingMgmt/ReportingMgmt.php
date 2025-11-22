<?php

namespace pharmacymanagement\src\ReportingMgmt;

use pharmacymanagement\src\DBConnection\DBConnection;

trait InventoryReport{
    public function generateInventoryReport() {
        $conn = DBConnection::getInstance();
        $stmt = $conn->prepare("SELECT p.product_name, i.strip, i.nooftablets 
                                FROM inventry i
                                JOIN product p ON i.product_id = p.id");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }   
}

trait SalesReport{
    public function generateSalesReport() {
        $conn = DBConnection::getInstance();
        $stmt = $conn->prepare("SELECT sb.id, pr.person_name, sb.amount, sb.discount, sb.total_amount, sb.payment_status, sb.payment_type 
                                FROM salesbill sb
                                JOIN prescription pr ON sb.prescription_id = pr.id");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }   
}

trait PrescriptionReport{
    public function generatePrescriptionReport() {
        $conn = DBConnection::getInstance();
        $stmt = $conn->prepare("SELECT person_name, product_name, no_of_strip, nooftablets 
                                FROM prescription");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }   
}   

trait ProductReport{
    public function generateProductReport() {

        echo "Generating Product Report...\n";
        /*$conn = DBConnection::getInstance();
        $stmt = $conn->prepare("SELECT product_name, batch_no, Manufacture_dt, Experiy_dt, MRP 
                                FROM product");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);*/
    }   
}   

class ReportingMgmt {

    use InventoryReport, SalesReport, PrescriptionReport, ProductReport;
    // Reporting management related methods will go here
}

