<?php

require '../includes/loadTemplate.php';
require '../includes/DatabaseConnection.php';
require '../classes/DatabaseTable.php';

//fetch categories for the top navigation
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$allCategories = $categoriesTable->findAll();

$title = "Jo's Jobs - Apply";

ob_start();

if (isset($_POST['submit'])) {
	if ($_FILES['cv']['error'] == 0) {
		$parts = explode('.', $_FILES['cv']['name']);
		$extension = end($parts);
		$fileName = uniqid() . '.' . $extension;
		move_uploaded_file($_FILES['cv']['tmp_name'], 'cvs/' . $fileName);

		$criteria = [
			'name' => $_POST['name'],
			'email' => $_POST['email'],
			'details' => $_POST['details'],
			'jobId' => $_POST['jobId'],
			'cv' => $fileName
		];
		$stmt = $pdo->prepare('INSERT INTO applicants (name, email, details, jobId, cv)
							VALUES (:name, :email, :details, :jobId, :cv)');
		$stmt->execute($criteria);

		echo '<main class="sidebar"> 
				<section class="left"></section>
				<section class="right">
					<h2 style="color: green;">Success!</h2>
					<p>Your application is complete. We will contact you after the closing date.</p>
				</section>
				</main>';
	} else {
		echo '<main class="sidebar"> 
				<section class="left"></section>
				<section class="right">
					<h2 style="color: red;">Error</h2>
					<p>There was an error uploading your CV. please try again.</p>
				</section>
				</main>';
	}
}
// display job details
else {
	//fetch the specific job based on the id in the url
	$stmt = $pdo->prepare('SELECT * FROM job WHERE id= :id');
	$stmt->execute(['id' => $_GET['id']]);
	$job = $stmt->fetch();
	?>

	<main class="sidebar">
		<section class="left">
			<ul>
				<?php foreach ($allCategories as $category): ?>
					<li><a href="category.php?id=<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></a></li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="right">
			<div style="background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 5px; margin-bottom:30px;">
				<h2 style="margin-top: 0; color: #264f87;"><?= htmlspecialchars($job['title']) ?></h2>
				<p><strong>Salary:</strong> <?= htmlspecialchars($job['salary']) ?></p>
				<p><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
				<p style="color: red; font-weight: bold;">Closing Date: <?= htmlspecialchars($job['closingDate']) ?></p>

				<hr style="border: 0; border-top: 1px solid #ccc; margin: 20px 0;">

				<div style="line-height: 1.6;">
					<?= nl2br(htmlspecialchars($job['description'])) ?>
				</div>

			</div>

			<h3>Apply for this role</h3>
			<form action="apply.php?id=<?= $job['id'] ?>" method="POST" enctype="multipart/form-data">
				<label>Your name</label>
				<input type="text" name="name" required />

				<label>E-mail address</label>
				<input type="email" name="email" required />

				<label>Cover letter</label>
				<textarea name="details" required></textarea>

				<label>CV</label>
				<input type="file" name="cv" required />

				<input type="hidden" name="jobId" value="<?= $job['id'] ?>" />

				<input type="submit" name="submit" value="Submit Application" style="background-color: #264f87; color: white; padding: 10px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 10px;" />
			</form>
		</section>
	</main> 

	<?php
	
}
$output = ob_get_clean();

//load the master layout
echo loadTemplate('../templates/layout.html.php', [
    'title' => $title,
    'output' => $output,
    'categories' => $allCategories
]);
?>



