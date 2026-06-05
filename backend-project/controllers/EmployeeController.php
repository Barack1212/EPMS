<?php
class EmployeeController {
    private $db;
    private $employee;

    public function __construct($db) {
        $this->db = $db;
        $this->employee = new Employee($db);
    }

    public function handleRequest() {
        AuthController::requireAuth();
        
        $method = $_SERVER['REQUEST_METHOD'];
        
        if ($method === 'GET') {
            if (isset($_GET['action']) && $_GET['action'] == 'count') {
                $count = $this->employee->getCount();
                http_response_code(200);
                echo json_encode(["count" => $count]);
                return;
            }

            $stmt = $this->employee->readAll();
            $num = $stmt->rowCount();
            
            $employees = [];
            if ($num > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    array_push($employees, $row);
                }
                http_response_code(200);
                echo json_encode($employees);
            } else {
                http_response_code(200);
                echo json_encode([]);
            }
        } elseif ($method === 'POST') {
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->employeeNumber) && !empty($data->firstName) && !empty($data->lastName) && !empty($data->departmentCode)) {
                // Validation
                if (!preg_match("/^[a-zA-Z\s]*$/", $data->firstName)) {
                    http_response_code(400);
                    echo json_encode(["message" => "First name should only contain letters."]);
                    return;
                }
                if (!preg_match("/^[a-zA-Z\s]*$/", $data->lastName)) {
                    http_response_code(400);
                    echo json_encode(["message" => "Last name should only contain letters."]);
                    return;
                }
                if (!empty($data->position) && !preg_match("/^[a-zA-Z\s]*$/", $data->position)) {
                    http_response_code(400);
                    echo json_encode(["message" => "Position should only contain letters."]);
                    return;
                }
                if (!empty($data->telephone)) {
                    if (!preg_match("/^\d{10}$/", $data->telephone)) {
                        http_response_code(400);
                        echo json_encode(["message" => "Telephone must be exactly 10 digits."]);
                        return;
                    }
                }

                $this->employee->employeeNumber = $data->employeeNumber;
                $this->employee->firstName = $data->firstName;
                $this->employee->lastName = $data->lastName;
                $this->employee->address = $data->address ?? '';
                $this->employee->position = $data->position ?? '';
                $this->employee->telephone = $data->telephone ?? '';
                $this->employee->gender = $data->gender ?? 'Other';
                $this->employee->hiredDate = $data->hiredDate ?? date('Y-m-d');
                $this->employee->departmentCode = $data->departmentCode;
                
                if ($this->employee->create()) {
                    http_response_code(201);
                    echo json_encode(["message" => "Employee created successfully."]);
                } else {
                    http_response_code(503);
                    echo json_encode(["message" => "Unable to create employee."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Incomplete data. Employee Number, First Name, Last Name and Department are required."]);
            }
        } elseif ($method === 'PUT') {
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->employeeNumber) && !empty($data->firstName) && !empty($data->lastName) && !empty($data->departmentCode)) {
                // Validation
                if (!preg_match("/^[a-zA-Z\s]*$/", $data->firstName)) {
                    http_response_code(400);
                    echo json_encode(["message" => "First name should only contain letters."]);
                    return;
                }
                if (!preg_match("/^[a-zA-Z\s]*$/", $data->lastName)) {
                    http_response_code(400);
                    echo json_encode(["message" => "Last name should only contain letters."]);
                    return;
                }
                if (!empty($data->position) && !preg_match("/^[a-zA-Z\s]*$/", $data->position)) {
                    http_response_code(400);
                    echo json_encode(["message" => "Position should only contain letters."]);
                    return;
                }
                if (!empty($data->telephone)) {
                    if (!preg_match("/^\d{10}$/", $data->telephone)) {
                        http_response_code(400);
                        echo json_encode(["message" => "Telephone must be exactly 10 digits."]);
                        return;
                    }
                }

                $this->employee->employeeNumber = $data->employeeNumber;
                $this->employee->firstName = $data->firstName;
                $this->employee->lastName = $data->lastName;
                $this->employee->address = $data->address ?? '';
                $this->employee->position = $data->position ?? '';
                $this->employee->telephone = $data->telephone ?? '';
                $this->employee->gender = $data->gender ?? 'Other';
                $this->employee->hiredDate = $data->hiredDate ?? date('Y-m-d');
                $this->employee->departmentCode = $data->departmentCode;
                
                if ($this->employee->update()) {
                    http_response_code(200);
                    echo json_encode(["message" => "Employee updated successfully."]);
                } else {
                    http_response_code(503);
                    echo json_encode(["message" => "Unable to update employee."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Incomplete data."]);
            }
        } elseif ($method === 'DELETE') {
            $data = json_decode(file_get_contents("php://input"));
            if (!empty($data->employeeNumber)) {
                $this->employee->employeeNumber = $data->employeeNumber;
                if ($this->employee->delete()) {
                    http_response_code(200);
                    echo json_encode(["message" => "Employee deleted successfully."]);
                } else {
                    http_response_code(503);
                    echo json_encode(["message" => "Unable to delete employee."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Employee Number is missing."]);
            }
        } else {
            http_response_code(405);
            echo json_encode(["message" => "Method not allowed"]);
        }
    }
}
?>