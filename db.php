<?php
// db.php
$DB_HOST = 'sql109.infinityfree.com';
$DB_USER = 'if0_40324533';
$DB_PASS = ''; // change to your MySQL root password
$DB_NAME = 'if0_40324533_blog_db';


$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
die('Connect Error: ' . $mysqli->connect_error);
}
// set charset
$mysqli->set_charset('utf8mb4');


// helper: start session if not started
if (session_status() === PHP_SESSION_NONE) {
session_start();
}


function is_logged_in() {
return !empty($_SESSION['user_id']);
}


function current_user_id() {
return $_SESSION['user_id'] ?? null;
}