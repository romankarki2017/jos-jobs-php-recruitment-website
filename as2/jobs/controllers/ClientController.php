<?php

class ClientController {
    private $clientTable;

    public function __construct($clientTable) {
        $this->clientTable = $clientTable;
    }

    public function saveClient($data) {
        return $this->clientTable->insert($data);
    }

    public function getClient($id) {
        return $this->clientTable->find('id', $id);
    }
}