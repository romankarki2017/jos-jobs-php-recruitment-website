<?php
require_once __DIR__ . '/../controllers/AdminController.php';
require_once __DIR__ . '/../classes/DatabaseTable.php';
use PHPUnit\Framework\TestCase;

class AdminControllerTest extends TestCase {

    public function testValidLoginReturnsTrue() {
        $mockTable = $this->createMock(DatabaseTable::class);

        // The database stores a HASHED password, so we hash it here too
        $hashedPassword = password_hash('secret', PASSWORD_DEFAULT);
        $mockTable->method('find')->willReturn([
            ['username' => 'admin', 'password' => $hashedPassword]
        ]);

        $controller = new AdminController($mockTable);
        $this->assertTrue($controller->login('admin', 'secret'));
    }

    public function testInvalidLoginReturnsFalse() {
        $mockTable = $this->createMock(DatabaseTable::class);
        // Mock the database returning an empty array (user not found)
        $mockTable->method('find')->willReturn([]);

        $controller = new AdminController($mockTable);
        $this->assertFalse($controller->login('admin', 'wrongpassword'));
    }

    public function testWrongPasswordReturnsFalse() {
        $mockTable = $this->createMock(DatabaseTable::class);

        // User exists but submitted password is wrong
        $hashedPassword = password_hash('correctpassword', PASSWORD_DEFAULT);
        $mockTable->method('find')->willReturn([
            ['username' => 'admin', 'password' => $hashedPassword]
        ]);

        $controller = new AdminController($mockTable);
        $this->assertFalse($controller->login('admin', 'wrongpassword'));
    }

    public function testLogoutFunctionality() {
        $mockTable = $this->createMock(DatabaseTable::class);
        $controller = new AdminController($mockTable);
        $this->assertTrue($controller->logout());
    }
}