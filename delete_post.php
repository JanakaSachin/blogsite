<?php
require 'db.php';
if (!is_logged_in()) {
header('Location: login.php');
exit;
}
$uid = current_user_id();
$id = intval($_GET['id'] ?? 0);
if ($id) {
$del = $mysqli->prepare('DELETE FROM posts WHERE id = ? AND user_id = ?');
$del->bind_param('ii', $id, $uid);
$del->execute();
}
header('Location: blog.php');
exit;