<?php


//fetch categories for the top navigation
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$allCategories = $categoriesTable->findAll();

$title = "Jo's Jobs - Careers Advice";

ob_start();
?>

<main class="home">
    <h2>Careers Advice</h2>
    <p>Welcome to our careers advice page. Here you will find top tips to help you hand your dream job.</p>

    <h3>1. Tailor Your CV</h3>
    <p>Always customize your CV for the specific job you are applying for. Highlight the experience that directly matches the job description.</p>

    <h3>2. Prepare for the Interview</h3>
    <p>Research the company beforehand. Practice common interview questions and have a few questions of your own ready to ask the employer.</p>

    <h3>3. Keep Learning</h3>
    <p>Constantly update your skills to stay competitive in the job market. Taking online courses can show employers you are dedicated to your profession.</p>
</main>

<?php 
$output = ob_get_clean();

//load the master layout
echo loadTemplate('../templates/layout.html.php', [
    'title' => $title,
    'output' => $output,
    'categories' => $allCategories
]);
?>