<?php
//
/**
 * @var string $title
 * @var string $output
 * @var array $categories
 */
?>
<!DOCTYPE html>
<html>
	<head>
		<link rel="stylesheet" href="/styles.css"/>
		<title><?=$title?></title>
	</head>
	<body>
	<header>
		<section>
			<aside>
				<h3>Office Hours:</h3>
				<p>Mon-Fri: 09:00-17:30</p>
				<p>Sat: 09:00-17:00</p>
				<p>Sun: Closed</p>
			</aside>
			<h1>Jo's Jobs</h1>

		</section>
	</header>
	<nav>
		<ul>
			<li><a href="/index.php?route=home">Home</a></li>
			<li>Jobs
				<ul>
					<?php foreach ($categories as $category): ?>
						<li><a href="/index.php?route=category&id=<?= $category['id'] ?>"><?= $category['name'] ?></a></li>
					<?php endforeach; ?>
        		</ul>
			</li>
			<li><a href="/index.php?route=careers">Careers Advice</a></li>
			<li><a href="/index.php?route=about">About Us</a></li>
			<li><a href="/index.php?route=contact">Contact Us</a></li>

			<li style="margin-top: 15px;"><a href="/admin/index.php" style="font-weight: bold; color: #ffcc00;">Login</a></li>
		</ul>

	</nav>
<img src="/images/randombanner.php"/>
	

<?=$output?>


	<footer>
		&copy; Jo's Jobs <?= date('Y') ?>
	</footer>
</body>
</html>
