<?php

class AuthController {
    private $supabase;

    public function __construct() {
        $this->supabase = new SupabaseClient();
    }

    public function signup($params = []) {
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true);
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'Email and password are required']);
            return;
        }

        $result = $this->supabase->signUp($email, $password);

        if ($result['status'] === 200 || $result['status'] === 201) {
            $_SESSION['user'] = $result['data']['user'];
            $_SESSION['token'] = $result['data']['access_token'];
            echo json_encode(['success' => true, 'user' => $result['data']['user']]);
        } else {
            http_response_code($result['status']);
            echo json_encode(['error' => $result['data']['message'] ?? 'Signup failed']);
        }
    }

    public function login($params = []) {
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true);
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'Email and password are required']);
            return;
        }

        $result = $this->supabase->signIn($email, $password);

        if ($result['status'] === 200) {
            $_SESSION['user'] = $result['data']['user'];
            $_SESSION['token'] = $result['data']['access_token'];
            echo json_encode(['success' => true, 'user' => $result['data']['user']]);
        } else {
            http_response_code($result['status']);
            echo json_encode(['error' => $result['data']['message'] ?? 'Login failed']);
        }
    }

    public function logout($params = []) {
        header('Content-Type: application/json');

        session_destroy();
        echo json_encode(['success' => true]);
    }
}
