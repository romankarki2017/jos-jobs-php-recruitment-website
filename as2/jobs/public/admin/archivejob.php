<?php
//Start the session FIRST so we can track if the admin is logged in or not.
session_start();

require '../../includes/DatabaseConnection.php';
require '../../classes/DatabaseTable.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
    header('Location: index.php');
    exit();
}

$jobsTable = new DatabaseTable($pdo, 'job', 'id');

if (isset($_POST['id'])){
    $job = $jobsTable->find('id', $_POST['id'])[0];

    // check for owener before archiving
	if ($_SESSION['user_type'] == 'client' && $job['clientId'] != $_SESSION['client_id']) {
		header('Location: jobs.php');
		exit();
	}

	//toggle the archive status
	$status = ($job['archived'] == 1) ? 0 : 1;

    $jobsTable->update([
        'id' => $_POST['id'],
        'archived' => $status
    ]);
    
}

header('Location: jobs.php');
exit();
?>
