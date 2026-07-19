<?php
require_once __DIR__ . '/../classes/DatabaseTable.php';
use PHPUnit\Framework\TestCase;

class DatabaseTableTest extends TestCase {

    private function buildTable(array $returnRows = []) {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetchAll')->willReturn($returnRows);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        return new DatabaseTable($pdo, 'job', 'id');
    }

    public function testCanBeInstantiated() {
        $pdo   = $this->createMock(PDO::class);
        $table = new DatabaseTable($pdo, 'category', 'id');
        $this->assertInstanceOf(DatabaseTable::class, $table);
    }

    public function testFindAllReturnsArray() {
        $table  = $this->buildTable([['id' => 1, 'title' => 'Developer']]);
        $result = $table->findAll();
        $this->assertIsArray($result);
        $this->assertCount(1, $result);
    }

    public function testFindAllReturnsEmptyArrayWhenNoRows() {
        $table  = $this->buildTable([]);
        $result = $table->findAll();
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function testFindReturnsSingleMatchingRow() {
        $table  = $this->buildTable([['id' => 5, 'title' => 'HR Manager']]);
        $result = $table->find('id', 5);
        $this->assertCount(1, $result);
        $this->assertEquals('HR Manager', $result[0]['title']);
    }

    public function testInsertCallsExecute() {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())->method('execute')->willReturn(true);
        $stmt->method('fetchAll')->willReturn([]);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $table = new DatabaseTable($pdo, 'job', 'id');
        $table->insert(['title' => 'New Job', 'salary' => '£20,000']);
    }

    public function testDeleteCallsExecuteWithId() {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
             ->method('execute')
             ->with(['id' => 3])
             ->willReturn(true);
        $stmt->method('fetchAll')->willReturn([]);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $table = new DatabaseTable($pdo, 'job', 'id');
        $table->delete(3);
    }
}