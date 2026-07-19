<?php
require_once __DIR__ . '/../controllers/EnquiryController.php';
require_once __DIR__ . '/../classes/DatabaseTable.php';
use PHPUnit\Framework\TestCase;

class EnquiryControllerTest extends TestCase {
    
    public function testSubmitEnquiryCallsInsert() {
        $mockTable = $this->createMock(DatabaseTable::class);
        
        $enquiryData = [
            'firstname' => 'Dipesh',
            'surname' => 'Yadav',
            'email' => 'yadav123@gmail.com',
            'enquiry' => 'I would like to post a job vacancy.',
            'status' => 'Pending',
            'dateReceived' => '2026-06-12'
        ];
        
        $mockTable->expects($this->once())
                  ->method('insert')
                  ->with($enquiryData)
                  ->willReturn(true);
        
        $controller = new EnquiryController($mockTable);
        $this->assertTrue($controller->saveEnquiry($enquiryData));
    }

    public function testListEnquiriesReturnsMockedData() {
        $mockTable = $this->createMock(DatabaseTable::class);
        
        $mockTable->method('findAll')
                  ->willReturn([['id' => 1, 'firstname' => 'Roman', 'status' => 'Complete']]);
        
        $controller = new EnquiryController($mockTable);
        $result = $controller->listEnquiries();
        
        $this->assertEquals('Roman', $result[0]['firstname']);
    }
}