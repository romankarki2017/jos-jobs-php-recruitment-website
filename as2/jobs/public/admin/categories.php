<?php
//Start the session FIRST so we can track if the admin is logged in or not.
session_start();

require '../../includes/loadTemplate.php';
require '../../includes/DatabaseConnection.php';
require '../../classes/DatabaseTable.php';

//fetch all categories. we use this both for nav bar and main table
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$allCategories = $categoriesTable->findAll();

$title = "Jo's Jobs - Manage Categories";

ob_start();
//secure the page -only shoe the table if they are logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
?>

	<h2>Categories</h2>
	<a class="new" href="addcategory.php" style="background-color: #28a745; color: white; padding: 8px 14px; border: none; font-size: 14px; border-radius: 4px;  cursor: pointer; display: inline-block; margin-bottom: 15px; font-weight: bold;">Add New Category</a>

	<table>
		<thead>
			<tr>
				<th>Name</th>
				<th style="width: 5%">&nbsp;</th>
				<th style="width: 5%">&nbsp;</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($allCategories as $category): ?>
				<tr>
					<td><?= $category['name'] ?></td>
					<td><a style="float: right; background-color:  blue; color: white; padding: 4px 10px; border: none; border-radius: 4px; font-size: 14px; cursor: pointer;" href="editcategory.php?id=<?= $category['id'] ?>" >Edit</a></td>
					<td>
						<form method="post" action="deletecategory.php">
							<input type="hidden" name="id" value="<?=$category['id']?>" />
							<input type="submit" name="submit" value="Delete" style="background-color:  red; color: white; padding: 4px 10px; border: none; border-radius: 4px; font-size: 14px; cursor: pointer;" onclick="return confirm('Are you sure you want to permanently delete this job?'); " />
						</form>
					</td>
				</tr>
			<?php endforeach; ?>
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

