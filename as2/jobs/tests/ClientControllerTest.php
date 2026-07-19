<?php
require_once __DIR__ . '/../controllers/ClientController.php';
require_once __DIR__ . '/../classes/DatabaseTable.php';
use PHPUnit\Framework\TestCase;

class ClientControllerTest extends TestCase {
    
    public function testAddClientCallsInsert() {
        $mockTable = $this->createMock(DatabaseTable::class);
        $mockTable->expects($this->once())
                  ->method('insert')
                  ->willReturn(true);
        
        $controller = new ClientController($mockTable);
        
        $clientData = [
            'username' => 'newclient',
            'password' => 'securepassword123'
        ];
        
        $this->assertTrue($controller->saveClient($clientData));
    }

    public function testGetClientReturnsSpecificData() {
        $mockTable = $this->createMock(DatabaseTable::class);
        $mockTable->method('find')
                  ->with('id', 1)
                  ->willReturn([['id' => 1, 'username' => 'client1']]);
        
        $controller = new ClientController($mockTable);
        $result = $controller->getClient(1);
        
        $this->assertEquals('client1', $result[0]['username']);
    }
}