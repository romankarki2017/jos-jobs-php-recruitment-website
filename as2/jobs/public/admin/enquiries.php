<?php
//Start the session FIRST so we can track if the admin is logged in or not.
session_start();

require '../../includes/loadTemplate.php';
require '../../includes/DatabaseConnection.php';
require '../../classes/DatabaseTable.php';

//secure the page -redirect immediately if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true || $_SESSION['user_type'] != 'staff') {
	header('Location: index.php');
	exit();
}

$enquiriesTable = new DatabaseTable($pdo, 'enquiries', 'id');
$staffTable = new DatabaseTable($pdo, 'staff', 'id');

//Handel the mark complete button click
if (isset($_POST['mark_complete'])) {
    $enquiriesTable->update([
        'id' => $_POST['enquiry_id'],
        'status' => 'Complete',
        'staffId' => $_SESSION['staff_id']
    ]);
    header('Location: enquiries.php');
    exit();
}

//fetch all message from the database
$enquiries = $enquiriesTable->findAll();

$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$allCategories = $categoriesTable->findAll();

$title = "Jo's Jobs - Customer Enquiries";

ob_start();
?>

<h2>Customer Enquiries</h2>

<table>
    <thead>
        <tr>
            <th style="width: 15%; padding: 12px; text-align: left; border-bottom: 2px solid black;">Name</th>
            <th style="width: 25%; padding: 12px; text-align: left; border-bottom: 2px solid black;">Contact Info</th>
            <th style="width: 30%; padding: 12px; text-align: left; border-bottom: 2px solid black;">Enquiry</th>
            <th style="width: 15%; padding: 12px; text-align: left; border-bottom: 2px solid black;">Date Received</th>
            <th style="width: 15%; padding: 12px; text-align: left; border-bottom: 2px solid black;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($enquiries) > 0): ?>
            <?php foreach ($enquiries as $enquiry): ?>
                <tr>
                    <td><?= htmlspecialchars($enquiry['firstname'] . ' ' . $enquiry['surname']) ?></td>
                    <td><a href="mailto:<?= htmlspecialchars($enquiry['email']) ?>"><?= htmlspecialchars($enquiry['email']) ?></a><br>
                    <span style="font-size: 0.9em; color: #555;"> <?= htmlspecialchars($enquiry['telephone']) ?></span>
                    </td>
                    <td><?= nl2br(htmlspecialchars($enquiry['enquiry'])) ?></td>

                    <td><?= htmlspecialchars($enquiry['dateReceived']) ?></td>

                    <td>
                        <?php if ($enquiry['status'] == 'Complete'): ?>
                            <?php 
                                $staffMember = $staffTable-> find('id', $enquiry['staffId'])[0];
                            ?>
                            <strong style="color: green;">Complete</strong><br>
                            <small>Handled by: <?= htmlspecialchars($staffMember['username']) ?></small>
                        <?php else: ?>
                            <form method="POST" action="enquiries.php">
                                <input type="hidden" name="enquiry_id" value="<?= $enquiry['id'] ?>">
                                <input type="submit" name="mark_complete" value="Mark Complete" style="background-color: #28a745; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>

            <tr>
                <td colspan="5" style="text-align: center; padding: 20px;">No messages found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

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

