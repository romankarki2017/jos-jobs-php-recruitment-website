<?php
//this is the master layout wrapper for the secure admin dash
//it wrapes around the admin pages so we dont have to repeate the sidebar and header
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
			<li><a href="/">Home</a></li>
			<li>Jobs
				<ul>
                    <?php foreach ($categories as $category): ?>
                        <li><a href="/category.php?id=<?= $category['id'] ?>"><?= $category['name'] ?></a></li>
                    <?php endforeach; ?>
        		</ul>
            </li>
            <li><a href="/index.php?route=careers">Careers Advice</a></li>
			<li><a href="/index.php?route=about">About Us</a></li>
			<li><a href="/index.php?route=contact">Contact Us</a></li>
        </ul>
    </nav>
    <img src="/images/randombanner.php"/>

    <main class="sidebar">
        <section class="left">
            <ul>
                <?php 
                if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true):
                ?>
                <li><a href="/admin/jobs.php">Jobs</a></li>

                <?php
                if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'staff'):
                ?>
                <li><a href="/admin/categories.php">Categories</a></li>
                <li><a href="/admin/enquiries.php">Enquiries</a></li>
                <li><a href="/admin/addclient.php" style="color: green; font-weight: bold;">+ Add Client</a></li>
                
                <li><a href="/admin/staff.php" style="color: green; font-weight: bold;">+ Manage Staff</a></li>
                <?php endif; ?>

                <li><a href="/admin/logout.php" style="color: #d9534f; font-weight: bold;">Log Out</a></li>

                <?php else: ?>
                    <li><span style="color: #bbb; font-style: italic; font-size: 14px;">Please Log In</span></li>
                <?php endif; ?>

                <li style="margin-top: 30px;"><a href="/">View Public Site</a></li>

            </ul>
        </section>

        <section class="right">
            <?=$output?>
        </section>
    </main>


    <footer>
        &copy; Jo's Jobs <?= date('Y') ?>
    </footer>
</body>
</html>