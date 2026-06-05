<?php
class Salary {
    private $conn;
    private $table_name = "Salary";

    public $salaryId;
    public $employeeNumber;
    public $grossSalary;
    public $totalDeduction;
    public $netSalary;
    public $month;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET employeeNumber=:empNum, grossSalary=:gross, totalDeduction=:deduct, netSalary=:net, month=:month";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":empNum", $this->employeeNumber);
        $stmt->bindParam(":gross", $this->grossSalary);
        $stmt->bindParam(":deduct", $this->totalDeduction);
        $stmt->bindParam(":net", $this->netSalary);
        $stmt->bindParam(":month", $this->month);

        return $stmt->execute();
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET grossSalary=:gross, totalDeduction=:deduct, netSalary=:net, month=:month WHERE salaryId=:id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":gross", $this->grossSalary);
        $stmt->bindParam(":deduct", $this->totalDeduction);
        $stmt->bindParam(":net", $this->netSalary);
        $stmt->bindParam(":month", $this->month);
        $stmt->bindParam(":id", $this->salaryId);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE salaryId = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->salaryId);
        return $stmt->execute();
    }
    
    public function searchByEmployee($empNum) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE employeeNumber = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $empNum);
        $stmt->execute();
        return $stmt;
    }
}
?>