<?php
//Start the session FIRST so we can track if the admin is logged in or not.
session_start();

require '../../includes/loadTemplate.php';
require '../../includes/DatabaseConnection.php';
require '../../classes/DatabaseTable.php';

//secure the page - only admin can create clients
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true || $_SESSION['user_type'] != 'staff'){
	header('Location: index.php');
	exit();
}

$clientTable = new DatabaseTable($pdo, 'client', 'id');
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');

// Handle the form submission
if (isset($_POST['submit'])) {
	//we securely hashed the password 
    $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

    //package the data
	$clientData = [
		'username' => $_POST['username'],
		'password' => $hashedPassword
	];

	//save it to client table
    $clientTable->insert($clientData);

	//redirect back to dash
	header('Location: index.php');
	exit();
}

$allCategories = $categoriesTable->findAll();
$title = "Jo's Jobs - Add Client Account";

ob_start();
?>

<h2>Add Client Account</h2>

<form action="" method="POST">
	<label>Username</label>
    <input type="text" name="username" required />

    <label>Password</label>
    <input type="password" name="password" required />


	<input type="submit" name="submit" value="Create Client Account" />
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

