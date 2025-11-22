<?php

namespace pharmacymanagement\src\RoleMgmt;

use pharmacymanagement\src\InventoryMgmt\InventoryMgmt;
use pharmacymanagement\src\ProductMgmt\ProductMgmt;
use pharmacymanagement\src\PrescriptionMgmt\PrescriptionMgmt;
use pharmacymanagement\src\SalesBillingMgmt\SalesBillingMgmt;
use pharmacymanagement\src\ReportingMgmt\ReportingMgmt;
use pharmacymanagement\src\SalesBillingMgmt\CashPayment;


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


class RoleMgmt extends Person {

   final public function getRole() {
        if ($this->name === "Guest") {
            $person = new Customer($this->name);
            //(new PrescriptionMgmt())->addPrescription("guest", "1", "10", "100");
        } else if ($this->name === "Sales") {
            $person = new Sales($this->name);
            //(new SalesBillingMgmt())->addSalesBill("1","100", "0","100","1",(new CashPayment()));
        } else if($this->name === "Stackkeeper") {
            $person = new Stackkeeper($this->name);
           // (new InventoryMgmt('1', "1", "10"))->addInventory();
        } else if($this->name === "Reporter") {
            $person = new Reporter($this->name);
            //(new ReportingMgmt())->generateInventoryReport();
            /*$ReportingMgmt = new ReportingMgmt();
            global $Report;
            if ($Report && is_callable($Report->generateReport)) {
                $generateReportClosure = $Report->generateReport;
                $generateReportClosure($ReportingMgmt, 'inventory'); // call the closure
            } else {
                throw new \Exception("Report object not initialized");
            }*/

        } else {
            $person = new Admin($this->name);
            //(new ProductMgmt())->addProduct("Dolo650", "Dolo2025", "2025-10-10", "2027-10-10", "100.00");
        }
        return $person->getRole();
    }
}