<?php
use pharmacymanagement\src\InventoryMgmt\InventoryMgmt;
use pharmacymanagement\src\ProductMgmt\ProductMgmt;
use pharmacymanagement\src\PrescriptionMgmt\PrescriptionMgmt;
use pharmacymanagement\src\SalesBillingMgmt\SalesBillingMgmt;
use pharmacymanagement\src\ReportingMgmt\ReportingMgmt;



spl_autoload_register(function ($class):void {
    $prefix = 'pharmacymanagement\\src\\';
    $base_dir = __DIR__ . '/src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});



echo "Welcome to the Pharmacy Management System!";



/*use pharmacymanagement\src\DBConnection\DBConnection;
$dbConnection = new DBConnection();
$conn = $dbConnection->getConnection();

if ($conn) {
    echo "Database connection established successfully.";
} else {
    echo "Failed to connect to the database.";
}*/


abstract class Person {
    protected $name;
    protected $role;

    public function __construct($name) {
        $this->name = $name;        
    }

    abstract public function getRole();

}


class Customer extends Person {
    public function getRole() {        
        return $this->role="Customer";
    }
}

class Admin extends Person {
    public function getRole() {
        return $this->role="Administrator";        
    }
}

class Sales extends Person {
    public function getRole() {
        return $this->role="Salesperson";        
    }
}

class Stackkeeper extends Person {
    public function getRole() {
        return $this->role="Stackkeeper";        
    }
}

class Reporter extends Person {
    public function getRole() {
        return $this->role="Reporter";        
    }
}


class Employee extends Person {

    public function getRole() {
        if ($this->name === "Guest") {
            $person = new Customer($this->name);
            //(new PrescriptionMgmt())->addPrescription("guest", "1", "10", "100");
        } else if ($this->name === "Sales") {
            $person = new Sales($this->name);
            //(new SalesBillingMgmt())->addSalesBill("1","100", "0","100","1","Cash");
        } else if($this->name === "Stackkeeper") {
            $person = new Stackkeeper($this->name);
            //(new InventoryMgmt())->addInventory('1', "1", "10");
        } else if($this->name === "Reporter") {
            $person = new Reporter($this->name);
            (new ReportingMgmt())->generateProductReport();
        } else {
            $person = new Admin($this->name);
            //(new ProductMgmt())->addProduct("Dolo650", "Dolo2025", "2025-10-10", "2027-10-10", "100.00");
        }
        return $person->getRole();
    }
}

//Guest -> Customer
//Pharmacist -> Administrator
//Sales -> Salesperson
//stackkeeper -> Stackkeeper
//reporter -> Reporter

$employee = new Employee("Reporter");
//echo "Employee Name: " . $employee->name . "\n";
echo "Employee Role: " . $employee->getRole() . "\n";



