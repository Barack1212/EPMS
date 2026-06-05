<?php
class Employee {
    private $conn;
    private $table_name = "Employee";

    public $employeeNumber;
    public $firstName;
    public $lastName;
    public $address;
    public $position;
    public $telephone;
    public $gender;
    public $hiredDate;
    public $departmentCode;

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
        $query = "INSERT INTO " . $this->table_name . " SET employeeNumber=:enum, firstName=:fn, lastName=:ln, address=:addr, position=:pos, telephone=:tel, gender=:gender, hiredDate=:hd, departmentCode=:dc";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":enum", $this->employeeNumber);
        $stmt->bindParam(":fn", $this->firstName);
        $stmt->bindParam(":ln", $this->lastName);
        $stmt->bindParam(":addr", $this->address);
        $stmt->bindParam(":pos", $this->position);
        $stmt->bindParam(":tel", $this->telephone);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":hd", $this->hiredDate);
        $stmt->bindParam(":dc", $this->departmentCode);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getCount() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'];
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                SET firstName=:fn, lastName=:ln, address=:addr, position=:pos, telephone=:tel, gender=:gender, hiredDate=:hd, departmentCode=:dc 
                WHERE employeeNumber=:enum";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":fn", $this->firstName);
        $stmt->bindParam(":ln", $this->lastName);
        $stmt->bindParam(":addr", $this->address);
        $stmt->bindParam(":pos", $this->position);
        $stmt->bindParam(":tel", $this->telephone);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":hd", $this->hiredDate);
        $stmt->bindParam(":dc", $this->departmentCode);
        $stmt->bindParam(":enum", $this->employeeNumber);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE employeeNumber = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->employeeNumber);
        return $stmt->execute();
    }
}
?>