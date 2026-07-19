<?php

//fetch all category for the top navigation bar
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$allCategories = $categoriesTable->findAll();

//set the title for the page
$title = "Jo's Jobs - About Us";

//Start capturing HTML specific to the homepage
ob_start();
?>

<main class="home">
	<p>Welcome to Jo's Jobs, we're a recruitment agency based in Northampton. We offer a range of different office jobs. Get in touch if you would like to list a job with us.</p>

</main>

<?php
//save the captured HTML into the variable $output
$output = ob_get_clean();

//load the master layout, injecting the title and $output variable
echo loadTemplate('../templates/layout.html.php', [
	'title' => $title,
	'output' => $output,
	'categories' => $allCategories
]);
?>