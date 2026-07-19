<?php
//Start the session FIRST so we can track if the admin is logged in or not.
session_start();

require '../../includes/loadTemplate.php';
require '../../includes/DatabaseConnection.php';
require '../../classes/DatabaseTable.php';

$staffTable = new DatabaseTable($pdo, 'staff', 'id');
$clientTable = new DatabaseTable($pdo, 'client', 'id');

//handle the login form submission
if (isset($_POST['submit'])) {
	$username = $_POST['username'];
	$password = $_POST['password'];

	//check the staff table first
	$staffResult = $staffTable->find('username', $username);
	if (count($staffResult) > 0) {
		$user = $staffResult[0];

		//verify the hashed password
		if (password_verify($password, $user['password'])){
			$_SESSION['loggedin'] = true;
			$_SESSION['username'] = $user['username']; 
			$_SESSION['user_type'] = 'staff';

			$_SESSION['staff_id'] = $user['id'];

			header('Location: index.php');
			exit();
		} else {
			$error = "Invalid password.";

		}
	}else {
		// if not found in staff table, check the client table
		$clientResult = $clientTable->find('username', $username);
		if (count($clientResult) > 0) {
			$user = $clientResult[0];

			if (password_verify($password, $user['password'])){
				$_SESSION['loggedin'] = true;
				$_SESSION['username'] = $user['username']; 
				$_SESSION['user_type'] = 'client';
				$_SESSION['client_id'] = $user['id']; // save id to track their job
				header('Location: index.php');
				exit();
			} else {
				$error = "Invalid password.";
			}
		} else {
		$error = "Invalid username.";
		}
	}
}

//fetch all categories for the top navigation bar 
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$allCategories = $categoriesTable->findAll();

$title = "Jo's Jobs - Admin Dashboard";

ob_start();
//if the admin is logged in, show the welcome message
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
?>
	<h2>You are now logged in as <?= htmlspecialchars($_SESSION['username']) ?></h2>
	<p>Account Type: <strong><?= ucfirst($_SESSION['user_type']) ?> Dashboard</strong></p>
	<p>Welcome to the secure admin dashboard.</p>

<?php
} 

//if they are not logged in, show the login from
else {
	?>

	<h2>Log in</h2>

	<?php if (isset($error)) { echo "<p style='color: red; font-weight: bold;'>$error</p>"; } ?>

	<form action="index.php" method="post" style="padding: 40px">
		<label>Username</label>
		<input type="text" name="username" required />

		<label>Password</label>
		<input type="password" name="password" required />
		<input type="submit" name="submit" value="Log In" />
	</form>
<?php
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

