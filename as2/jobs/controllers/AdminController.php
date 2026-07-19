<?php
class AdminController {
    private $staffTable;

    public function __construct($staffTable) {
        $this->staffTable = $staffTable;
    }

    public function login($username, $password) {
        $user = $this->staffTable->find('username', $username);
        if (count($user) > 0 && password_verify($password, $user[0]['password'])) { 
            return true;
        }
        return false;
    }

    public function logout() {
        // Simulating destroying a session
        return true; 
    }

    public function getDashboardTitle() {
        return "Admin Dashboard";
    }
}