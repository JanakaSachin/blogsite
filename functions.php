<?php
// functions.php - small helpers used across the app
require_once __DIR__ . '/db.php';

function esc($s) {
	return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function current_user() {
	global $mysqli;
	$id = current_user_id();
	if (!$id) return null;
	$stmt = $mysqli->prepare('SELECT id, username, email FROM users WHERE id = ? LIMIT 1');
	$stmt->bind_param('i', $id);
	$stmt->execute();
	$res = $stmt->get_result();
	return $res->fetch_assoc();
}

function redirect($url) {
	header('Location: ' . $url);
	exit;
}
