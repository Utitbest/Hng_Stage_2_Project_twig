<?php

class SupabaseClient {
    private $url;
    private $apiKey;

    public function __construct() {
        $this->url = SUPABASE_URL;
        $this->apiKey = SUPABASE_ANON_KEY;
    }

    private function request($method, $path, $data = null, $token = null) {
        $url = $this->url . $path;

        $headers = [
            'apikey: ' . $this->apiKey,
            'Content-Type: application/json',
        ];

        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpCode,
            'data' => json_decode($response, true)
        ];
    }

    public function signUp($email, $password) {
        return $this->request('POST', '/auth/v1/signup', [
            'email' => $email,
            'password' => $password
        ]);
    }

    public function signIn($email, $password) {
        return $this->request('POST', '/auth/v1/token?grant_type=password', [
            'email' => $email,
            'password' => $password
        ]);
    }

    public function query($table, $method = 'GET', $data = null, $token = null, $id = null) {
        $path = '/rest/v1/' . $table;
        if ($id) {
            $path .= '?id=eq.' . $id;
        }
        return $this->request($method, $path, $data, $token);
    }

    public function select($table, $token = null, $filters = []) {
        $path = '/rest/v1/' . $table . '?select=*';

        foreach ($filters as $key => $value) {
            $path .= '&' . $key . '=eq.' . urlencode($value);
        }

        return $this->request('GET', $path, null, $token);
    }

    public function insert($table, $data, $token) {
        return $this->request('POST', '/rest/v1/' . $table, $data, $token);
    }

    public function update($table, $id, $data, $token) {
        $path = '/rest/v1/' . $table . '?id=eq.' . $id;
        return $this->request('PATCH', $path, $data, $token);
    }

    public function delete($table, $id, $token) {
        $path = '/rest/v1/' . $table . '?id=eq.' . $id;
        return $this->request('DELETE', $path, null, $token);
    }
}
