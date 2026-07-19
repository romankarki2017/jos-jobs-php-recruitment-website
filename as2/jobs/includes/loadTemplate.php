<?php
// It takes a template file name and an array of variable
//extract the variable so template can use them 
function loadTemplate($filename, $templateVars){
    extract($templateVars);

    ob_start();
    include $filename;
    return ob_get_clean();
}