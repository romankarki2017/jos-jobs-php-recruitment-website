<?php
function autoloader($className) {
    // This looks inside your 'classes' folder and finds the file that matches the class name
    $fileName = str_replace('\\', '/', $className) . '.php';
    $file = __DIR__ . '/../classes/' . $fileName;
    
    // If the file exists, bring it in automatically!
    if (file_exists($file)) {
        require $file;
    }
}

// Tell PHP to use our custom function whenever it encounters a new class
spl_autoload_register('autoloader');