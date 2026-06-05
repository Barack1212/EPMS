<?php
class SalaryController {
    private $db;
    private $salary;

    public function __construct($db) {
        $this->db = $db;
        $this->salary = new Salary($db);
    }

    public function handleRequest() {
        AuthController::requireAuth();
        
        $method = $_SERVER['REQUEST_METHOD'];
        
        if ($method === 'GET') {
            if (isset($_GET['employeeNumber'])) {
                $stmt = $this->salary->searchByEmployee($_GET['employeeNumber']);
            } else {
                $stmt = $this->salary->readAll();
            }
            
            $num = $stmt->rowCount();
            $salaries = [];
            if ($num > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    array_push($salaries, $row);
                }
                http_response_code(200);
                echo json_encode($salaries);
            } else {
                http_response_code(200);
                echo json_encode([]);
            }
        } elseif ($method === 'POST') {
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->employeeNumber) && isset($data->grossSalary) && isset($data->totalDeduction) && !empty($data->month)) {
                // Validation
                if (!is_numeric($data->grossSalary) || $data->grossSalary < 0) {
                    http_response_code(400);
                    echo json_encode(["message" => "Gross salary must be a non-negative number."]);
                    return;
                }
                if (!is_numeric($data->totalDeduction) || $data->totalDeduction < 0) {
                    http_response_code(400);
                    echo json_encode(["message" => "Total deduction must be a non-negative number."]);
                    return;
                }

                $this->salary->employeeNumber = $data->employeeNumber;
                $this->salary->grossSalary = $data->grossSalary;
                $this->salary->totalDeduction = $data->totalDeduction;
                $this->salary->netSalary = $data->grossSalary - $data->totalDeduction;
                $this->salary->month = $data->month;
                
                if ($this->salary->create()) {
                    http_response_code(201);
                    echo json_encode(["message" => "Salary created successfully."]);
                } else {
                    http_response_code(503);
                    echo json_encode(["message" => "Unable to create salary."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Incomplete data."]);
            }
        } elseif ($method === 'PUT') {
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->salaryId) && isset($data->grossSalary) && isset($data->totalDeduction) && !empty($data->month)) {
                // Validation
                if (!is_numeric($data->grossSalary) || $data->grossSalary < 0) {
                    http_response_code(400);
                    echo json_encode(["message" => "Gross salary must be a non-negative number."]);
                    return;
                }
                if (!is_numeric($data->totalDeduction) || $data->totalDeduction < 0) {
                    http_response_code(400);
                    echo json_encode(["message" => "Total deduction must be a non-negative number."]);
                    return;
                }

                $this->salary->salaryId = $data->salaryId;
                $this->salary->grossSalary = $data->grossSalary;
                $this->salary->totalDeduction = $data->totalDeduction;
                $this->salary->netSalary = $data->grossSalary - $data->totalDeduction;
                $this->salary->month = $data->month;
                
                if ($this->salary->update()) {
                    http_response_code(200);
                    echo json_encode(["message" => "Salary updated successfully."]);
                } else {
                    http_response_code(503);
                    echo json_encode(["message" => "Unable to update salary."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Incomplete data."]);
            }
        } elseif ($method === 'DELETE') {
            $data = json_decode(file_get_contents("php://input"));
            if (!empty($data->salaryId)) {
                $this->salary->salaryId = $data->salaryId;
                if ($this->salary->delete()) {
                    http_response_code(200);
                    echo json_encode(["message" => "Salary deleted successfully."]);
                } else {
                    http_response_code(503);
                    echo json_encode(["message" => "Unable to delete salary."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Salary ID is missing."]);
            }
        } else {
            http_response_code(405);
            echo json_encode(["message" => "Method not allowed"]);
        }
    }
}
?>