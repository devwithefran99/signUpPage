<?php 

$dbHost = 'localhost';
$dbUserName = 'root';
$dbPassword = '';
$dbName = 'todo_apps';

$conn = mysqli_connect($dbHost, $dbUserName, $dbPassword, $dbName);

if (!$conn) {
die("Connection Failed: ");
}