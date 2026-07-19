<?php
//Database connection details
$pdo = new PDO('mysql:dbname=job;host=mysql;charset=utf8mb4', 'student', 'student');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
