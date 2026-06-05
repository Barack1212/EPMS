<?php
class DepartmentController {
    private $db;
    private $department;

    public function __construct($db) {
        $this->db = $db;
        $this->department = new Department($db);
    }

    public function handleRequest() {
        AuthController::requireAuth();
        
        $method = $_SERVER['REQUEST_METHOD'];
        
        if ($method === 'GET') {
            $stmt = $this->department->readAll();
            $num = $stmt->rowCount();
            
            $departments = [];
            if ($num > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    array_push($departments, $row);
                }
                http_response_code(200);
                echo json_encode($departments);
            } else {
                http_response_code(200);
                echo json_encode([]);
            }
        } elseif ($method === 'POST') {
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->departmentCode) && !empty($data->departmentName) && isset($data->grossSalary) && isset($data->totalDeduction)) {
                // Validation
                if (!preg_match("/^[a-zA-Z\s]*$/", $data->departmentName)) {
                    http_response_code(400);
                    echo json_encode(["message" => "Department name should only contain letters."]);
                    return;
                }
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

                $this->department->departmentCode = $data->departmentCode;
                $this->department->departmentName = $data->departmentName;
                $this->department->grossSalary = $data->grossSalary;
                $this->department->totalDeduction = $data->totalDeduction;
                
                if ($this->department->create()) {
                    http_response_code(201);
                    echo json_encode(["message" => "Department created successfully."]);
                } else {
                    http_response_code(503);
                    echo json_encode(["message" => "Unable to create department."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Incomplete data."]);
            }
        } elseif ($method === 'PUT') {
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->departmentCode) && !empty($data->departmentName) && isset($data->grossSalary) && isset($data->totalDeduction)) {
                // Validation
                if (!preg_match("/^[a-zA-Z\s]*$/", $data->departmentName)) {
                    http_response_code(400);
                    echo json_encode(["message" => "Department name should only contain letters."]);
                    return;
                }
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

                $this->department->departmentCode = $data->departmentCode;
                $this->department->departmentName = $data->departmentName;
                $this->department->grossSalary = $data->grossSalary;
                $this->department->totalDeduction = $data->totalDeduction;
                
                if ($this->department->update()) {
                    http_response_code(200);
                    echo json_encode(["message" => "Department updated successfully."]);
                } else {
                    http_response_code(503);
                    echo json_encode(["message" => "Unable to update department."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Incomplete data."]);
            }
        } elseif ($method === 'DELETE') {
            $data = json_decode(file_get_contents("php://input"));
            if (!empty($data->departmentCode)) {
                $this->department->departmentCode = $data->departmentCode;
                if ($this->department->delete()) {
                    http_response_code(200);
                    echo json_encode(["message" => "Department deleted successfully."]);
                } else {
                    http_response_code(503);
                    echo json_encode(["message" => "Unable to delete department."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Department code is missing."]);
            }
        } else {
            http_response_code(405);
            echo json_encode(["message" => "Method not allowed"]);
        }
    }
}
?>