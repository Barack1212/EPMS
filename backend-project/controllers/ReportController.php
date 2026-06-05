<?php
class ReportController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getMonthlyReport() {
        AuthController::requireAuth();
        
        $method = $_SERVER['REQUEST_METHOD'];
        
        if ($method === 'GET') {
            $query = "SELECT 
                        e.firstName, 
                        e.lastName, 
                        e.position, 
                        d.departmentName as department, 
                        s.netSalary, 
                        s.month 
                      FROM Salary s
                      JOIN Employee e ON s.employeeNumber = e.employeeNumber
                      JOIN Department d ON e.departmentCode = d.departmentCode
                      ORDER BY s.month DESC, e.lastName ASC";
                      
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            
            $num = $stmt->rowCount();
            $reports = [];
            
            if ($num > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    array_push($reports, $row);
                }
            }
            
            http_response_code(200);
            echo json_encode($reports);
            
        } else {
            http_response_code(405);
            echo json_encode(["message" => "Method not allowed"]);
        }
    }
}
?>