<?php
class AuthController {
    private $db;
    private $admin;

    public function __construct($db) {
        $this->db = $db;
        $this->admin = new Admin($db);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["message" => "Method not allowed"]);
            return;
        }

        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->username) && !empty($data->password)) {
            $this->admin->username = $data->username;
            $this->admin->password = $data->password;
            
            if ($this->admin->login()) {
                $_SESSION['admin_id'] = $this->admin->id;
                http_response_code(200);
                echo json_encode(["message" => "Login successful", "user" => $data->username]);
            } else {
                http_response_code(401);
                echo json_encode(["message" => "Invalid credentials"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data"]);
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["message" => "Method not allowed"]);
            return;
        }

        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->username) && !empty($data->password)) {
            // Validation
            if (!empty($data->fullname) && !preg_match("/^[a-zA-Z\s]*$/", $data->fullname)) {
                http_response_code(400);
                echo json_encode(["message" => "Full name should only contain letters."]);
                return;
            }
            if (!empty($data->phone) && !preg_match("/^\d{10}$/", $data->phone)) {
                http_response_code(400);
                echo json_encode(["message" => "Phone number must be exactly 10 digits."]);
                return;
            }
            if (strlen($data->password) < 6 || !preg_match("/[a-zA-Z]/", $data->password) || !preg_match("/\d/", $data->password)) {
                http_response_code(400);
                echo json_encode(["message" => "Password must be at least 6 characters and contain both letters and numbers."]);
                return;
            }

            $this->admin->username = $data->username;
            $this->admin->password = $data->password;
            $this->admin->fullname = $data->fullname ?? '';
            $this->admin->phone = $data->phone ?? '';
            
            if ($this->admin->create()) {
                http_response_code(201);
                echo json_encode(["message" => "Admin registered successfully"]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Registration failed"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data"]);
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        http_response_code(200);
        echo json_encode(["message" => "Logged out successfully"]);
    }

    public function checkAuth() {
        if (isset($_SESSION['admin_id'])) {
            http_response_code(200);
            echo json_encode(["authenticated" => true]);
        } else {
            http_response_code(401);
            echo json_encode(["authenticated" => false, "message" => "Not authenticated"]);
        }
    }

    public static function requireAuth() {
        if (!isset($_SESSION['admin_id'])) {
            http_response_code(401);
            echo json_encode(["message" => "Unauthorized access"]);
            exit();
        }
    }
}
?>