<?php
// delete_account.php - delete current user's account and their posts (posts cascade)
require 'db.php';
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: blog.php');
    exit;
}

$uid = current_user_id();
if ($uid) {
    // delete user (posts are cascade-deleted by FK)
    $del = $mysqli->prepare('DELETE FROM users WHERE id = ?');
    $del->bind_param('i', $uid);
    $del->execute();
}

// destroy session and redirect to front page with a flag
session_unset();
session_destroy();
header('Location: index.php?deleted=1');
exit;
