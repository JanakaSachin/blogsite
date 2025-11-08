<?php
require 'db.php';
if (!is_logged_in()) {
	header('Location: login.php');
	exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$title = trim($_POST['title'] ?? '');
	$content = trim($_POST['content'] ?? '');
	if (!$title) $errors[] = 'Title is required.';
	if (!$content) $errors[] = 'Content is required.';

	if (empty($errors)) {
		$uid = current_user_id();
		$ins = $mysqli->prepare('INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)');
		$ins->bind_param('iss', $uid, $title, $content);
		if ($ins->execute()) {
			$_SESSION['flash'] = 'Post published successfully.';
			$_SESSION['flash_type'] = 'success';
		} else {
			$_SESSION['flash'] = 'Failed to publish post. Try again.';
			$_SESSION['flash_type'] = 'error';
		}
	} else {
		// join errors into a single flash message
		$_SESSION['flash'] = implode(' ', $errors);
		$_SESSION['flash_type'] = 'error';
	}
}

header('Location: blog.php');
exit;