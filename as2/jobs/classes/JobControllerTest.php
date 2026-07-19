<?php
require_once __DIR__ . '/../controllers/JobController.php';
require_once __DIR__ . '/../classes/DatabaseTable.php';
use PHPUnit\Framework\TestCase;

class JobControllerTest extends TestCase {
    public function testListJobsReturnsMockedArray() {
        $mockTable = $this->createMock(DatabaseTable::class);
        $mockTable->method('findAll')->willReturn([['id' => 1, 'title' => 'Web Developer']]);
        
        $controller = new JobController($mockTable);
        $this->assertCount(1, $controller->listJobs());
    }

    public function testGetJobReturnsSpecificMockedJob() {
        $mockTable = $this->createMock(DatabaseTable::class);
        $mockTable->method('find')->with('id', 5)->willReturn([['id' => 5, 'title' => 'IT Manager']]);
        
        $controller = new JobController($mockTable);
        $result = $controller->getJob(5);
        $this->assertEquals('IT Manager', $result[0]['title']);
    }

    public function testSaveJobCallsInsertOnMockDatabase() {
        $mockTable = $this->createMock(DatabaseTable::class);
        $jobData = ['title' => 'New Job'];
        $mockTable->expects($this->once())->method('insert')->with($jobData)->willReturn(true);
        
        $controller = new JobController($mockTable);
        $this->assertTrue($controller->saveJob($jobData));
    }

    public function testDeleteJobCallsDeleteOnMockDatabase() {
        $mockTable = $this->createMock(DatabaseTable::class);
        $mockTable->expects($this->once())->method('delete')->with(3)->willReturn(true);
        
        $controller = new JobController($mockTable);
        $this->assertTrue($controller->deleteJob(3));
    }
}