<?php


//create instance of new database table class
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$jobsTable = new DatabaseTable($pdo, 'job', 'id');


//figure out category id from url
$categoryId =  isset($_GET['id']) ? $_GET['id'] : 1;

//get the current category name. find() return an array, so we take the first item[0]
$currentCategory = $categoriesTable->find('id', $categoryId)[0];
$title = "Jo's Jobs - " . htmlspecialchars($currentCategory['name']);

// fetch all categories for the dynamic sidebar and top navigation
$allCategories = $categoriesTable->findAll();

//check if user searched for anythings
$searchTitle = isset($_GET['title']) ? $_GET['title'] : '';
$searchLocation = isset($_GET['location']) ? $_GET['location'] : '';


//getting active jobs for this category
$sql = 'SELECT * FROM job WHERE categoryId = :categoryId AND closingDate >= :today AND archived = 0';
$params = [
    'categoryId' => $categoryId,
    'today' => date('Y-m-d')
];

//if the user typed the title, we added it to the SQL query
if (!empty($searchTitle)) {
    $sql .= ' AND title LIKE :title';
    $params['title'] = '%' . $searchTitle . '%';
}

// if the user typed the location, we add it to sql query
if (!empty($searchLocation)) {
    $sql .= ' AND location LIKE :location';
    $params['location'] = '%' . $searchLocation . '%';
}

//prepare and execute our query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$activeJobs = $stmt->fetchAll();

ob_start();
?>

<main class="sidebar">
    <section class="left">
        <ul>
            <?php foreach ($allCategories as $category): ?>
                <li <?= ($category['id'] == $categoryId) ? 'class="current"' : '' ?>>
                    <a href="/index.php?route=category&id=<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
        

    <section class="right">
        <h2><?= htmlspecialchars($currentCategory['name']) ?> Jobs</h2>

        <form action="/index.php" method="GET" style="margin-bottom: 20px; padding: 15px; background-color: #f4f4f4; border-radius: 5px; overflow: hidden;">
            
            <input type="hidden" name="route" value="category" />
            <input type="hidden" name="id" value="<?= $categoryId ?>" />

            <label style="float: left; margin-right: 10px; margin-top: 5px;">Job Title:</label>
            <input type="text" name="title" value="<?= htmlspecialchars($searchTitle) ?>"  style="float: left; width: 150px; margin-right: 20px; padding: 5px;" placeholder="e.g. Manager" />

            <label style="float: left; margin-right: 10px; margin-top: 5px;">Location:</label>
            <input type="text" name="location" value="<?= htmlspecialchars($searchLocation) ?>" style="float: left; width: 150px; margin-right: 20px; padding: 5px; "placeholder="e.g. London" />

            <input type="submit" value="Search" style="float: left; width: 100px; padding: 5px; margin-top: 0;" />

        </form>

        <ul class="listing">
            <?php if (count($activeJobs) > 0): ?>

                <?php foreach ($activeJobs as $job): ?>
                    <li>
                        <div class="details">
                            <h2><?= htmlspecialchars($job['title'])?></h2>
                            <h3><?= htmlspecialchars($job['salary'])?></h3>
                            <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
                            <p><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
                            <p style="color: red; font-weight: bold;">Closing Date: <?= $job['closingDate'] ?></p>
                            <a class="more" href="apply.php?id=<?= $job['id'] ?>">Apply for this job</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No jobs found matching your search criteria in this category.</p>
            <?php endif; ?>
        </ul>
    </section>
</main>

<?php
$output = ob_get_clean();

//we load the layout and pass the $allcategories array to it
echo loadTemplate('../templates/layout.html.php', [
    'title' => $title,
    'output' => $output,
    'categories' => $allCategories
]);
?>
