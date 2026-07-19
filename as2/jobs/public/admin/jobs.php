<?php
//Start the session FIRST so we can track if the admin is logged in or not.
session_start();

require '../../includes/loadTemplate.php';
require '../../includes/DatabaseConnection.php';
require '../../classes/DatabaseTable.php';

//fetch all categories for the nav bar.
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$allCategories = $categoriesTable->findAll();

$title = "Jo's Jobs - Manage Jobs";

ob_start();
//secure the page 
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
	//Fixing the N+1 problem. we use a left join to count applicants in a single query
	$sql = 'SELECT job.id, job.title, job.archived, job.dateReceived, category.name AS category_name, COUNT(applicants.id) AS applicant_count
	    	FROM job
	    	LEFT JOIN applicants ON job.id = applicants.jobId
	    	LEFT JOIN category ON job.categoryId = category.id';
	$conditions = [];
	$params = [];

	//if the user is client, forcefuly restrict the query to their id
	if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'client') {
		$conditions[] = 'job.clientId = :clientId';
		$params['clientId'] = $_SESSION['client_id'];
	}

	//check if filter is applied or not
	if (isset($_GET['category']) && !empty($_GET['category'])) {
		$conditions[] = 'job.categoryId = :categoryId';
		$params['categoryId'] = $_GET['category'];
	}

	//build the where clause if there are any conditions to apply
	if (count($conditions) > 0) {
		$sql .= ' WHERE ' . implode(' AND ', $conditions);
	}

	//finish the query by grouping and sorting by new
	$sql .= ' GROUP BY job.id ORDER BY job.dateReceived DESC';
	
	//execute query
	$stmt = $pdo->prepare($sql);
	$stmt->execute($params);
	$jobs = $stmt->fetchAll();
?>

	<h2>Jobs</h2>
	<a class="new" href="editjob.php" style="background-color: #28a745; color: white; padding: 8px 14px; border: none; font-size: 14px; border-radius: 4px;  cursor: pointer; display: inline-block; margin-bottom: 15px; font-weight: bold;">Add New Job</a>

	<form action="jobs.php" method="GET" style="margin-bottom: 20px; padding: 15px; background-color: #f4f4f4; border-radius: 5px; overflow: hidden;">
		<label style="float: left; margin-right: 10px; margin-top: 5px;">Filter by Category:</label>
		<select name="category" style="float: left; width: 200px; margin-right: 20px; padding: 5px;">
			<option value="">All Category</option>
			<?php foreach ($allCategories as $category): ?>
				<option value="<?= $category['id'] ?>" <?php if (isset($_GET['category']) && $_GET['category'] == $category['id']) echo 'selected = "selected"'; ?>>
					<?= $category['name'] ?>
				</option>
			<?php endforeach; ?>
		</select>

		<input type="submit" value="Filter" style="float: left; width: 100px; padding: 5px; margin-top: 0;" />
	</form>

	<table>
		<thead>
			<tr>
				<th>Title</th>
				<th>Category</th> 
				<th>Date Received</th>
				<th>Status</th>
				<th>Applicants</th>
				<th style="width: 5%">&nbsp;</th>
				<th style="width: 5%">&nbsp;</th>
				<th style="width: 5%">&nbsp;</th>
			</tr>
		</thead>
		<tbody>
			<?php if (count($jobs) > 0): ?>
				<?php foreach ($jobs as $job): ?>
					<tr>
						<td><?= $job['title'] ?></td>
						<td><?= $job['category_name'] ?></td> 
						<td><?= $job['dateReceived'] ?></td> 
						<td><strong style="color: <?= $job['archived'] == 1 ? 'red' : 'green'  ?>;"><?= $job['archived'] == 1 ? 'Archived' : 'Active' ?></strong></td>

						<td>
							<a href="applicants.php?id=<?= $job['id'] ?>" style="background-color: #17a2b8; color: white; padding: 4px 10px; border: none; border-radius: 4px; font-size: 14px; margin-right: 5px;">
								View Applicants (<?= $job['applicant_count'] ?>)
							</a>
						</td>
						<td><a style="float: right; background-color:  blue; color: white; padding: 4px 10px; border: none; border-radius: 4px; font-size: 14px; cursor: pointer; " href="editjob.php?id=<?= $job['id'] ?>">Edit</a></td>

						<td>
							<form method="post" action="archivejob.php">
								<input type="hidden" name="id" value="<?= $job['id'] ?>" />
								<input type="submit" name="submit" value="<?= $job['archived'] == 1 ? 'Restore' : 'Archive' ?>" value="Delete" style="background-color:  #ff9800; color: white; padding: 4px 10px; border: none; border-radius: 4px; font-size: 14px; cursor: pointer;" />
							</form>
						</td>

						<td>
							<form method="post" action="deletejob.php">
								<input type="hidden" name="id" value="<?= $job['id'] ?>" />
								<input type="submit" name="submit" value="Delete" style="background-color:  red; color: white; padding: 4px 10px; border: none; border-radius: 4px; font-size: 14px; cursor: pointer;" onclick="return confirm('Are you sure you want to permanently delete this job?'); "/>
							</form>
						</td>						
					
					</tr>
				<?php endforeach; ?>
			<?php else: ?>
				<tr>
					<td colspan="8" style="text-align: center; padding: 20px;">No jobs found</td>
				</tr>
			<?php endif; ?>
		</tbody>
	</table>

<?php
} else {
	//if they are not logged in, immediately redirect them to login dashboard
	header('Location: index.php');
	exit();
}

//save the captured HTML into the variable $output
$output = ob_get_clean();

//load the master layout, injecting the title and $output variable
echo loadTemplate('../../admintemplate/adminlayout.html.php', [
	'title' => $title,
	'output' => $output,
	'categories' => $allCategories
]);
?>

