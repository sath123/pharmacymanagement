<?php

use pharmacymanagement\src\RoleMgmt\RoleMgmt;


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



echo "Welcome to the Pharmacy Management System!\n";



/*use pharmacymanagement\src\DBConnection\DBConnection;
$dbConnection = new DBConnection();
$conn = $dbConnection->getConnection();

if ($conn) {
    echo "Database connection established successfully.";
} else {
    echo "Failed to connect to the database.";
}*/




//Guest -> Customer
//Pharmacist -> Administrator
//Sales -> Salesperson
//stackkeeper -> Stackkeeper
//reporter -> Reporter

$employee = new RoleMgmt("Reporter");
//echo "Employee Name: " . $employee->name . "\n";
echo "Employee Role: " . $employee->getRole() . "\n";



