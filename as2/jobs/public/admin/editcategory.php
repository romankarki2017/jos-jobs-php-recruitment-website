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

$categoriesTable = new DatabaseTable($pdo, 'category', 'id');

// Handle the form submission
if (isset($_POST['submit'])) {
	//package the form data into array
	$categoryData = [
		'id' => $_POST['id'],
		'name' => $_POST['name']
	];

	//safely update the record
	$categoriesTable->update($categoryData);

	//redirect back to categories dash
	header('Location: categories.php');
	exit();
}


// check if id is provided in url or not
if (!isset($_GET['id'])) {
	header('Location: categories.php');
	exit();
}

//fetch current category data to prefill the form
$currentCategory = $categoriesTable->find('id', $_GET['id'])[0];

//fetch all cateories for the top navigation
$allCategories = $categoriesTable->findAll();
$title = "Jo's Jobs - Edit Category";

ob_start();
?>

<h2>Edit Category</h2>

<form action="" method="POST">

	<input type="hidden" name="id" value="<?= $currentCategory['id'] ?>" />
	<label>Name</label>
	<input type="text" name="name" value="<?= $currentCategory['name'] ?>" required />

	
	<input type="submit" name="submit" value="Save Changes" />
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

