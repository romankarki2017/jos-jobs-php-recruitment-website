<?php
class DatabaseTable {
    private $db;
    private $tableName;
    private $primaryKeyCol;

    public function __construct($databaseConnection, $tableName, $primaryKeyCol = 'id') {
        $this->db = $databaseConnection;
        $this->tableName = $tableName;
        $this->primaryKeyCol = $primaryKeyCol;
    }

    public function find($column, $value) {
        $query = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $column . ' = :value';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['value' => $value]);

        return $stmt->fetchAll();
    }

    public function findAll() {
        $query = 'SELECT * FROM ' . $this->tableName;
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function insert($data) {
        $columns = array_keys($data);
        $columnList = implode(', ', $columns);
        $placeholderList = implode(', :', $columns);

        $sql = 'INSERT INTO ' . $this->tableName . ' (' . $columnList . ') VALUES (:' . $placeholderList . ')';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
    }

    public function delete($idValue){
        $sql = 'DELETE FROM ' . $this->tableName . ' WHERE ' . $this->primaryKeyCol . ' = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $idValue]);
    }

    public function save($data) {
        try {
            $this->insert($data);
        } 
        catch (Exception $e) {
            $this->update($data);
        }

    }

    public function update($data) {
        $sql = 'UPDATE ' . $this->tableName . ' SET ';

        $assignments = [];
        foreach ($data as $column => $value) {
            $assignments[] = $column . ' = :' . $column;
        }
        $sql .= implode(', ', $assignments);
        $sql .= ' WHERE ' . $this->primaryKeyCol . ' = :primaryKey';

        $data['primaryKey'] = $data[$this->primaryKeyCol];
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
    }
}