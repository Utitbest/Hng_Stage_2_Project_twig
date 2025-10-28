<?php

class TicketController {
    private $supabase;

    public function __construct() {
        $this->supabase = new SupabaseClient();
    }

    private function getToken() {
        return $_SESSION['token'] ?? null;
    }

    public function list($params = []) {
        header('Content-Type: application/json');

        $token = $this->getToken();
        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $result = $this->supabase->select('tickets', $token);

        if ($result['status'] === 200) {
            echo json_encode($result['data']);
        } else {
            http_response_code($result['status']);
            echo json_encode(['error' => 'Failed to fetch tickets']);
        }
    }

    public function get($params) {
        header('Content-Type: application/json');

        $token = $this->getToken();
        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $result = $this->supabase->select('tickets', $token, ['id' => $params['id']]);

        if ($result['status'] === 200 && !empty($result['data'])) {
            echo json_encode($result['data'][0]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ticket not found']);
        }
    }

    public function create($params = []) {
        header('Content-Type: application/json');

        $token = $this->getToken();
        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        $data = [
            'title' => $input['title'] ?? '',
            'description' => $input['description'] ?? '',
            'status' => $input['status'] ?? 'open',
            'priority' => $input['priority'] ?? 'medium',
            'user_id' => $_SESSION['user']['id']
        ];

        $result = $this->supabase->insert('tickets', $data, $token);

        if ($result['status'] === 201) {
            echo json_encode($result['data']);
        } else {
            http_response_code($result['status']);
            echo json_encode(['error' => 'Failed to create ticket']);
        }
    }

    public function update($params) {
        header('Content-Type: application/json');

        $token = $this->getToken();
        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        $data = [
            'title' => $input['title'] ?? '',
            'description' => $input['description'] ?? '',
            'status' => $input['status'] ?? 'open',
            'priority' => $input['priority'] ?? 'medium',
        ];

        $result = $this->supabase->update('tickets', $params['id'], $data, $token);

        if ($result['status'] === 200 || $result['status'] === 204) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code($result['status']);
            echo json_encode(['error' => 'Failed to update ticket']);
        }
    }

    public function delete($params) {
        header('Content-Type: application/json');

        $token = $this->getToken();
        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $result = $this->supabase->delete('tickets', $params['id'], $token);

        if ($result['status'] === 200 || $result['status'] === 204) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code($result['status']);
            echo json_encode(['error' => 'Failed to delete ticket']);
        }
    }
}
