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

//create our database table instance
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');

// Handle the form submission
if (isset($_POST['submit'])) {
	//package the form data into array
	$categoryData = [
		'name' => $_POST['name']
	];

	$categoriesTable->insert($categoryData);

	//redirect the admin back to the category list so they can see their category
	header('Location: categories.php');
	exit();
}

$allCategories = $categoriesTable->findAll();
$title = "Jo's Jobs - Add Category";

ob_start();
?>

<h2>Add Category</h2>
<form action="" method="POST">
	<label>Name</label>
	<input type="text" name="name" required />
	<input type="submit" name="submit" value="Add Category" />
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

