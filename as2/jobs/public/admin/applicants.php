<?php
//Start the session FIRST so we can track if the admin is logged in or not.
session_start();

require '../../includes/loadTemplate.php';
require '../../includes/DatabaseConnection.php';
require '../../classes/DatabaseTable.php';

//secure the page -redirect immediately if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
	header('Location: index.php');
	exit();
}

// we need an id to know which jobs applicants we are viewing
if (!isset($_GET['id'])) {
	header('Location: jobs.php');
	exit();
}

$jobsTable = new DatabaseTable($pdo, 'job', 'id');
$applicantsTable = new DatabaseTable($pdo, 'applicants', 'id');

//fetch job to check ownership and display the title
$jobResult = $jobsTable->find('id', $_GET['id']);

//if job doesnt exist, send them back
if (count($jobResult) == 0) {
	header('Location: jobs.php');
	exit();
}

$job = $jobResult[0];

//if they are client, verify they actually own job
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'client') {
	if ($job['clientId'] != $_SESSION['client_id']) {
		header('Location: jobs.php');
		exit();
	}
}
//fetch all aapplicants for specific job
$applicants = $applicantsTable->find('jobId', $_GET['id']);

//fetch categories for the nav bar
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$allCategories = $categoriesTable->findAll();

$title = "Jo's Jobs - Applicants for " . htmlspecialchars($job['title']);

ob_start();
?>

<h2>Applicants for: <?= htmlspecialchars($job['title']) ?></h2>

<table>
	<thead>
		<tr>
			<th style="width: 20%; padding: 12px; text-align: left; border-bottom: 2px solid black;">Name</th>
			<th style="width: 25%; padding: 12px; text-align: left; border-bottom: 2px solid black;">Email</th>
			<th style="width: 40%; padding: 12px; text-align: left; border-bottom: 2px solid black;">Details</th>
			<th style="width: 15%; padding: 12px; text-align: left; border-bottom: 2px solid black;">CV</th>
		</tr>
	</thead>

	<tbody>
		<?php if (count($applicants) > 0): ?>
			<?php foreach($applicants as $applicant): ?>
				<tr>
					<td><?= htmlspecialchars($applicant['name']) ?></td>
					<td><a href="mailto:<?= htmlspecialchars($applicant['email']) ?>"><?= htmlspecialchars($applicant['email']) ?></a></td>
					<td><?= nl2br(htmlspecialchars($applicant['details'])) ?></td>

					<td><a href="../cvs/<?= htmlspecialchars($applicant['cv']) ?>" target="_blank">Download CV</a></td>

				</tr>
			<?php endforeach; ?>
		<?php else: ?>
			<tr>
				<td colspan="4" style="text-align: center; padding: 20px;">No applicants found for this job.</td>
			</tr>
		<?php endif; ?>
	</tbody>
</table>

<p style="margin-top: 20px;"><a href="jobs.php" style="text-decoration: none; font-weight: bold; color: #333;">&larr; Back to Jobs</a></p>

<?php
$output = ob_get_clean();

//load the master layout, injecting the title and $output variable
echo loadTemplate('../../admintemplate/adminlayout.html.php', [
	'title' => $title,
	'output' => $output,
	'categories' => $allCategories
]);
?>
