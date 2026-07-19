<?php

class EnquiryController {
    private $enquiryTable;

    public function __construct($enquiryTable) {
        $this->enquiryTable = $enquiryTable;
    }

    public function saveEnquiry($data) {
        return $this->enquiryTable->insert($data);
    }

    public function listEnquiries() {
        return $this->enquiryTable->findAll();
    }
}