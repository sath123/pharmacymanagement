<?php

namespace pharmacymanagement\src\ReportingMgmt;

use pharmacymanagement\src\DBConnection\DBConnection;
use PDO;

trait InventoryReport{
    public function generateInventoryReport() {

        try {
            echo "Generating Inventory Report...\n";
            // $conn = DBConnection::getInstance();
            // $stmt = $conn->prepare("SELECT *  FROM inventry");
            // $stmt->execute();
            // $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            // print_r($result);
        } catch (\Exception $e) {
            echo "Error generating inventory report: " . $e->getMessage();
            return [];  
        }
        
    }   
}

trait SalesReport{
    public function generateSalesReport() {

        try {
            echo "Generating Sales Report...\n";
            // $conn = DBConnection::getInstance();
            // $stmt = $conn->prepare("SELECT * FROM salesbill");
            // $stmt->execute();
            // return $stmt->fetchAll(\PDO::FETCH_ASSOC);

        } catch (\Exception $e) {
            echo "Error generating sales report: " . $e->getMessage();
            return [];
        }

        
    }   
}

trait PrescriptionReport{
    public function generatePrescriptionReport() {
        try {
            echo "Generating Prescription Report...\n";

            // $conn = DBConnection::getInstance();
            // $stmt = $conn->prepare("SELECT person_name, product_name, no_of_strip, nooftablets 
            //                         FROM prescription");
            // $stmt->execute();
            // return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            echo "Error generating prescription report: " . $e->getMessage();
            return [];
        }
    }
}



trait ProductReport {

    public function generateProductReport() {
        try {
             echo "Generating Product Report...\n";
            // $conn = DBConnection::getInstance();
            // $stmt = $conn->prepare("SELECT * FROM product");
            // $stmt->execute();
            // $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            // print_r($results);
        } catch (\Exception $e) {
            echo "Error generating product report: " . $e->getMessage();
            return [];
        }
       
    }   
}   

class ReportingMgmt {

    use InventoryReport, SalesReport, PrescriptionReport,ProductReport;
   
}

/*
$Report = new class {
    public  $generateReport;
    public function __construct() {    
        $this->generateReport = function(ReportingMgmt $reportingMgmt, $reportType) {
            switch ($reportType) {
                case 'inventory':
                    return $reportingMgmt->generateInventoryReport();
                case 'sales':
                    return $reportingMgmt->generateSalesReport();
                case 'prescription':
                    return $reportingMgmt->generatePrescriptionReport();
                case 'product':
                    return $reportingMgmt->generateProductReport();
                default:
                    throw new \Exception("Invalid report type: $reportType");
            }
        };
    }
};*/
