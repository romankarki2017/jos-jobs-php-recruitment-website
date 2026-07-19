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

    // ── Construction ──

    public function testCanBeInstantiated() {
        $pdo   = $this->createMock(PDO::class);
        $table = new DatabaseTable($pdo, 'category', 'id');
        $this->assertInstanceOf(DatabaseTable::class, $table);
    }

    // findAll()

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

    public function testFindAllReturnsMultipleRows() {
        $table  = $this->buildTable([
            ['id' => 1, 'title' => 'Developer'],
            ['id' => 2, 'title' => 'Manager'],
            ['id' => 3, 'title' => 'Designer'],
        ]);
        $result = $table->findAll();
        $this->assertCount(3, $result);
    }

    // find() 

    public function testFindReturnsSingleMatchingRow() {
        $table  = $this->buildTable([['id' => 5, 'title' => 'HR Manager']]);
        $result = $table->find('id', 5);
        $this->assertCount(1, $result);
        $this->assertEquals('HR Manager', $result[0]['title']);
    }

    public function testFindReturnsEmptyWhenNoMatch() {
        $table  = $this->buildTable([]);
        $result = $table->find('id', 999);
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function testFindByUsername() {
        $table  = $this->buildTable([['id' => 1, 'username' => 'admin']]);
        $result = $table->find('username', 'admin');
        $this->assertEquals('admin', $result[0]['username']);
    }

    //  insert()

    public function testInsertCallsExecute() {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())->method('execute')->willReturn(true);
        $stmt->method('fetchAll')->willReturn([]);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $table = new DatabaseTable($pdo, 'job', 'id');
        $table->insert(['title' => 'New Job', 'salary' => '£20,000']);
    }

    public function testInsertWithMultipleFields() {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
             ->method('execute')
             ->with([
                 'title'    => 'IT Manager',
                 'salary'   => '£40,000',
                 'location' => 'London',
             ])
             ->willReturn(true);
        $stmt->method('fetchAll')->willReturn([]);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $table = new DatabaseTable($pdo, 'job', 'id');
        $table->insert([
            'title'    => 'IT Manager',
            'salary'   => '£40,000',
            'location' => 'London',
        ]);
    }

    // delete() 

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

    public function testDeleteWithDifferentId() {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
             ->method('execute')
             ->with(['id' => 99])
             ->willReturn(true);
        $stmt->method('fetchAll')->willReturn([]);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $table = new DatabaseTable($pdo, 'job', 'id');
        $table->delete(99);
    }

    // update() 

    public function testUpdateCallsExecute() {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
             ->method('execute')
             ->willReturn(true);
        $stmt->method('fetchAll')->willReturn([]);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $table = new DatabaseTable($pdo, 'job', 'id');
        $table->update(['id' => 1, 'title' => 'Updated Title']);
    }

    public function testUpdateWithMultipleFields() {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
             ->method('execute')
             ->willReturn(true);
        $stmt->method('fetchAll')->willReturn([]);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $table = new DatabaseTable($pdo, 'job', 'id');
        $table->update([
            'id'       => 5,
            'title'    => 'Senior Developer',
            'salary'   => '£55,000',
            'location' => 'Manchester',
        ]);
    }

    // ── save() ──

    public function testSaveCallsInsertForNewRecord() {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
             ->method('execute')
             ->willReturn(true);
        $stmt->method('fetchAll')->willReturn([]);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $table = new DatabaseTable($pdo, 'job', 'id');
        // save() tries insert first — no id means it is a new record
        $table->save(['title' => 'Brand New Job', 'salary' => '£25,000']);
    }
}