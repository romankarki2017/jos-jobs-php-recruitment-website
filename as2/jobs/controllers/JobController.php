<?php
class JobController {
    private $jobsTable;

    public function __construct($jobsTable) {
        $this->jobsTable = $jobsTable;
    }

    public function listJobs() {
        return $this->jobsTable->findAll();
    }

    public function getJob($id) {
        return $this->jobsTable->find('id', $id);
    }

    public function saveJob($jobData) {
        return $this->jobsTable->insert($jobData);
    }

    public function deleteJob($id) {
        return $this->jobsTable->delete($id);
    }
}