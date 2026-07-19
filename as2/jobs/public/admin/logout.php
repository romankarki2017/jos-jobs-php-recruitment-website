<?php
session_start();
session_destroy(); // completely wipes your login session
header('Location: index.php'); //kick back to logon screen
exit();
?>