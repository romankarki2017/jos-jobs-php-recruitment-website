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
	//if they are client, verify they actually own this job before deleting
	if ($_SESSION['user_type'] == 'client'){
		$job = $jobsTable->find('id', $_POST['id'])[0];

		if ($job['clientId'] != $_SESSION['client_id']) {
			//kick it back to jobs list
			header('Location: jobs.php');
			exit();
		}
	}

	//if we pass the check, safe to delete
	$jobsTable->delete($_POST['id']);
}

header('Location: jobs.php');
exit();
?>

