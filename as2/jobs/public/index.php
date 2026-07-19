<?php
// fire up the autoloader and database first
require '../includes/autoload.php';
require '../includes/DatabaseConnection.php';
require '../includes/loadTemplate.php';

// check the URL to see what page the user want
// If they didnt ask for a page, default to home
$route = $_GET['route'] ?? 'home';

//route them to the correct file
if ($route == 'home') {
    require 'home.php';
} 
elseif ($route == 'contact') {
    require 'contact.php';
} 
elseif ($route == 'apply') {
    require 'apply.php';
} 
elseif ($route == 'category') {
    require 'category.php';
}
// The new static pages requested by Jo
elseif ($route == 'careers') {
    require 'careers.php';
}
elseif ($route == 'about') {
    require 'about.php';
}
elseif ($route == 'it') {
    require 'it.php';
}
elseif ($route == 'hr') {
    require 'hr.php';
}
elseif ($route == 'sales') {
    require 'sales.php';
}
else {
    //if they type a URL that doesn't exist, send them home safely
    require 'home.php';
}