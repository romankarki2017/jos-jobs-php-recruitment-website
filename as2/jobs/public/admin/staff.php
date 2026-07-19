<?php
session_start();

require '../../includes/loadTemplate.php';
require '../../includes/DatabaseConnection.php';
require '../../classes/DatabaseTable.php';

// only staff can manage staff accounts
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true || $_SESSION['user_type'] != 'staff') {
    header('Location: index.php');
    exit();
}

$staffTable = new DatabaseTable($pdo, 'staff', 'id');

// handle delete request
if (isset($_POST['delete_id'])) {
    // Prevent admin from deleting their own account
    if ($_POST['delete_id'] != $_SESSION['staff_id']) {
        $staffTable->delete($_POST['delete_id']);
    } else {
        $deleteError = 'You cannot delete your own account.';
    }
    if (!isset($deleteError)) {
        header('Location: staff.php');
        exit();
    }
}

$allStaff      = $staffTable->findAll();
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$allCategories = $categoriesTable->findAll();

$title = "Jo's Jobs - Manage Staff";

ob_start();
?>

<h2>Manage Staff Accounts</h2>

<a href="addstaff.php"
   style="background-color:#28a745;color:white;padding:8px 14px;border-radius:4px;
          font-size:14px;font-weight:bold;display:inline-block;margin-bottom:15px;text-decoration:none;">
    + Add New Staff Member
</a>

<?php if (isset($deleteError)): ?>
    <p style="color: red; font-weight: bold;"><?= htmlspecialchars($deleteError) ?></p>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Username</th>
            <th style="width:15%"></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($allStaff as $member): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($member['username']) ?>
                    <?php if ($member['id'] == $_SESSION['staff_id']): ?>
                        <em style="color:#888; font-size:13px;">(you)</em>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($member['id'] != $_SESSION['staff_id']): ?>
                        <form method="post" action="staff.php"
                              onsubmit="return confirm('Are you sure you want to remove this staff account?');">
                            <input type="hidden" name="delete_id" value="<?= $member['id'] ?>" />
                            <input type="submit" value="Delete"
                                   style="background-color:red;color:white;padding:4px 10px;
                                          border:none;border-radius:4px;font-size:14px;cursor:pointer;" />
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$output = ob_get_clean();

echo loadTemplate('../../admintemplate/adminlayout.html.php', [
    'title'      => $title,
    'output'     => $output,
    'categories' => $allCategories,
]);