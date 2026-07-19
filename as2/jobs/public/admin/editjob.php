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

//create our database table instance for both jobs and categories
$jobsTable = new DatabaseTable($pdo, 'job', 'id');
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');

// Handle the form submission
if (isset($_POST['submit'])) {
	//package the form data into array
	$jobData = [
		'title' => $_POST['title'],
		'description' => $_POST['description'],
		'salary' => $_POST['salary'],
		'location' => $_POST['location'],
		'categoryId' => $_POST['categoryId'],
		'closingDate' => $_POST['closingDate']
	];

	//if there is no id, we are adding a new job
	if (empty($_POST['id'])) {
		$jobData['dateReceived'] = date('Y-m-d');
		$jobData['archived'] = 0;

		if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'client') {
			$jobData['clientId'] = $_SESSION['client_id'];
		}
		$jobsTable->insert($jobData);
	}

	//If there is an id, we are editing existing job
	else {
		//verify owner before saving updates
		$existingJob = $jobsTable->find('id', $_POST['id'])[0];
		if ($_SESSION['user_type'] == 'client' && $existingJob['clientId'] != $_SESSION['client_id']) {
			header('Location: jobs.php');
			exit();
		}
		$jobData['id'] = $_POST['id'];
		$jobsTable->update($jobData);
	}

	header('Location: jobs.php');
	exit();
}

//fetch category for drop down
$allCategories = $categoriesTable->findAll();


// check if we are loading an existing job to edit
if (isset($_GET['id'])) {
	$jobResult = $jobsTable->find('id', $_GET['id']);

	if (count($jobResult) > 0) {
		$job = $jobResult[0];

		//veryfing the ownership before showimg from
		if ($_SESSION['user_type'] == 'client' && $job['clientId'] != $_SESSION['client_id']) {
			header('Location: jobs.php');
			exit();
		}
	}
	$title = "Jo's Jobs - Edit Job";

} else {
	// if no id passed, prepare a blank form for adding
	$job = [];
	$title = "Jo's Jobs - Add Job";

}

ob_start();
?>

<h2><?= isset($_GET['id']) ? 'Edit Job' : 'Add Job' ?></h2>

<form action="editjob.php" method="POST">
	<input type="hidden" name="id" value="<?= $job['id'] ?? '' ?>" />

	<label>Title</label>
	<input type="text" name="title" value="<?= htmlspecialchars($job['title'] ?? '') ?>" required />

	<label>Description</label>
	<textarea name="description" required><?= htmlspecialchars($job['description'] ?? '')?></textarea>


	<label>Location</label>
	<input type="text" name="location" value="<?= htmlspecialchars($job['location'] ?? '') ?>" required />

	<label>Salary</label>
	<input type="text" name="salary" value="<?= htmlspecialchars($job['salary'] ?? '') ?>" required />

	<label>Category</label>
	<select name="categoryId">
		<?php foreach ($allCategories as $category): ?>
			<option value="<?= $category['id'] ?>" <?= (isset($job['categoryId']) && $job['categoryId'] == $category['id']) ? 'selected="selected"' : '' ?>>
				<?= $category['name'] ?>
			</option>
		<?php endforeach; ?>
	</select>

	<label>Closing Date</label>
	
	<input type="date" name="closingDate" value="<?= htmlspecialchars($job['closingDate'] ?? '') ?>" required />
	<input type="submit" name="submit" value="<?= isset($_GET['id']) ? 'Save Changes' : 'Add Job' ?>" />
</form>

<?php
//save the captured HTML into the variable $output
$output = ob_get_clean();

//load the master layout, 
echo loadTemplate('../../admintemplate/adminlayout.html.php', [
	'title' => $title,
	'output' => $output,
	'categories' => $allCategories
]);
?>

