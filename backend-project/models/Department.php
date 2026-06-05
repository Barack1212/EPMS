<?php
class Department {
    private $conn;
    private $table_name = "Department";

    public $departmentCode;
    public $departmentName;
    public $grossSalary;
    public $totalDeduction;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET departmentCode=:code, departmentName=:name, grossSalary=:gross, totalDeduction=:deduction";
        $stmt = $this->conn->prepare($query);

        $this->departmentCode = htmlspecialchars(strip_tags($this->departmentCode));
        $this->departmentName = htmlspecialchars(strip_tags($this->departmentName));
        $this->grossSalary = htmlspecialchars(strip_tags($this->grossSalary));
        $this->totalDeduction = htmlspecialchars(strip_tags($this->totalDeduction));

        $stmt->bindParam(":code", $this->departmentCode);
        $stmt->bindParam(":name", $this->departmentName);
        $stmt->bindParam(":gross", $this->grossSalary);
        $stmt->bindParam(":deduction", $this->totalDeduction);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE departmentCode = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->departmentCode);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->departmentName = $row['departmentName'];
            $this->grossSalary = $row['grossSalary'];
            $this->totalDeduction = $row['totalDeduction'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET departmentName=:name, grossSalary=:gross, totalDeduction=:deduction WHERE departmentCode=:code";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $this->departmentName);
        $stmt->bindParam(":gross", $this->grossSalary);
        $stmt->bindParam(":deduction", $this->totalDeduction);
        $stmt->bindParam(":code", $this->departmentCode);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE departmentCode = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->departmentCode);
        return $stmt->execute();
    }
}
?>