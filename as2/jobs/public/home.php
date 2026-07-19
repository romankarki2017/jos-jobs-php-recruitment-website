<?php
//fetch all categories for the top navigation bar and the main list
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$allCategories = $categoriesTable->findAll();

// get the 5 jobs closing soonest, only active jobs
$stmt = $pdo->prepare('SELECT * FROM job WHERE closingDate >= :today AND archived = 0 ORDER BY closingDate ASC LIMIT 5');
$stmt->execute(['today' => date('Y-m-d')]);
$closingSoonJobs = $stmt->fetchAll(); 

//set the title for the page
$title = "Jo's Jobs - Home";

//Start capturing HTML specific to the homepage
ob_start();
?>
<main class="home">
	<h2>Welcome to Jo's Jobs</h2>
	<p>Welcome to Jo's Jobs, we're a recruitment agency based in Northampton. We offer a range of different office jobs. Get in touch if you would like to list a job with us.</p>
	<h3 style="margin-top: 40px; border-bottom: 2px solid #ccc; padding-bottom: 10px;">Hurry! Jobs Closing Soon</h3>

	<ul class="listing">
		<?php foreach ($closingSoonJobs as $job): ?>
			<li style="padding: 15px; border-bottom: 1px solid #eee; overflow: hidden;">
				<div class="info">
					<h4 style="margin: 0; color: #333; font-size: 1.2em;"><?= htmlspecialchars($job['title']) ?></h4>
					<p style="margin: 5px 0;"><strong>Salary:</strong><?= htmlspecialchars($job['salary']) ?></p>
					<p style="margin: 5px 0;"><strong>Location:</strong><?= htmlspecialchars($job['location']) ?></p>

					<p style="margin: 0; color: red; font-weight: bold;">
						Closing Date: <?= htmlspecialchars($job['closingDate']) ?>
					</p>

					<a href="apply.php?id=<?= $job['id'] ?>" style="display: block; margin-top: 10px; font-weight: bold; color: #264f87; padding: 8px 15px; text-decoration: none; border-radius: 5px">Apply Now &rarr;</a>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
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
