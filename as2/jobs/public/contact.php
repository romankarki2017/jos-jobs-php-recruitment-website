<?php

//fetch all category for the top navigation bar
$enquiriesTable = new DatabaseTable($pdo, 'enquiries', 'id');
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');

$messageSent = false;

//handle the form submission
if (isset($_POST['submit'])) {
    $enquiryData = [
        'firstname' => $_POST['firstname'],
        'surname' => $_POST['surname'],
        'email' => $_POST['email'],
        'telephone' => $_POST['telephone'],
        'enquiry' => $_POST['enquiry'],
        'status' => 'pending',
        'dateReceived' => date('Y-m-d')
        
    ];

    //save the message to database
    $enquiriesTable->insert($enquiryData);
    $messageSent = true; //trigger the success message
}
//fetch category for navigation bar
$allCategories = $categoriesTable->findAll();
$title = "Jo's Jobs - Contact Us";

ob_start();
?>
<main class="home">
<h2>Contact Us</h2>

<?php if ($messageSent): ?>
    <p style="color: green; font-weight: bold; padding: 20px;">Thank you for your message! Jo's Jobs will get back to you shortly. </p>
    <a href="index.php" style="margin-left: 20px; background-color: #264f87; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px;">&larr; Return to Home</a>
<?php else: ?>

    <p style="padding: 0 20px;">Have a question? Send Us a message using the form below.</p>

    <form action="index.php?route=contact" method="post" style="padding: 20px;">
        <label style="display: block; margin-top: 10px; font-weight: bold;">First Name</label>
        <input type="text" name="firstname" required style="width: 100%; padding: 8px"/>

        <label style="display: block; margin-top: 10px; font-weight: bold;">Surname</label>
        <input type="text" name="surname" required style="width: 100%; padding: 8px"/>

        <label style="display: block; margin-top: 10px; font-weight: bold;">Email Address</label>
        <input type="email" name="email" required style="width: 100%; padding: 8px"/>

        <label style="display: block; margin-top: 10px; font-weight: bold;">Telephone</label>
        <input type="text" name="telephone" required style="width: 100%; padding: 8px"/>

        <label style="display: block; margin-top: 10px; font-weight: bold;">Enquiry</label>
        <textarea name="enquiry" required style="height: 150px; width: 100%; padding: 8px;"></textarea>

        <input type="submit" name="submit" value="Send Message" style="margin-top: 15px; background-color: #264f87; color: white; padding: 10px 20px; border: none; border-radius:4px; font-weight: bold; cursor: pointer;" />
    </form>

    <div style="clear: both;"></div>
<?php endif; ?>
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