<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

session_start();

require_once 'config/database.php';
require_once 'models/Admin.php';
require_once 'models/Department.php';
require_once 'models/Employee.php';
require_once 'models/Salary.php';

require_once 'controllers/AuthController.php';
require_once 'controllers/DepartmentController.php';
require_once 'controllers/EmployeeController.php';
require_once 'controllers/SalaryController.php';
require_once 'controllers/ReportController.php';

$database = new Database();
$db = $database->getConnection();

$route = isset($_GET['route']) ? $_GET['route'] : '';

switch ($route) {
    case 'login':
        $auth = new AuthController($db);
        $auth->login();
        break;
    case 'register':
        $auth = new AuthController($db);
        $auth->register();
        break;
    case 'logout':
        $auth = new AuthController($db);
        $auth->logout();
        break;
    case 'check-auth':
        $auth = new AuthController($db);
        $auth->checkAuth();
        break;
    case 'departments':
        $dept = new DepartmentController($db);
        $dept->handleRequest();
        break;
    case 'employees':
        $emp = new EmployeeController($db);
        $emp->handleRequest();
        break;
    case 'salaries':
        $salary = new SalaryController($db);
        $salary->handleRequest();
        break;
    case 'reports':
        $report = new ReportController($db);
        $report->getMonthlyReport();
        break;
    default:
        http_response_code(404);
        echo json_encode(["message" => "Endpoint not found."]);
        break;
}
?>