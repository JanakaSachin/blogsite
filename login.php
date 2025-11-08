<?php
require 'db.php';
if (is_logged_in()) {
	header('Location: blog.php');
	exit;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username_or_email = trim($_POST['username_or_email'] ?? '');
	$password = $_POST['password'] ?? '';

	if (!$username_or_email || !$password) $errors[] = 'Fill both fields.';

	if (empty($errors)) {
		$stmt = $mysqli->prepare('SELECT id, username, password FROM users WHERE username = ? OR email = ? LIMIT 1');
		$stmt->bind_param('ss', $username_or_email, $username_or_email);
		$stmt->execute();
		$res = $stmt->get_result();
		if ($user = $res->fetch_assoc()) {
			if (password_verify($password, $user['password'])) {
				// login
				$_SESSION['user_id'] = $user['id'];
				$_SESSION['username'] = $user['username'];
				header('Location: blog.php');
				exit;
			} else {
				$errors[] = 'Invalid credentials.';
			}
		} else {
			$errors[] = 'User not found.';
		}
	}
}
?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Blog.com - Login</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
<div style="display:flex;justify-content:space-between;align-items:center;">
	<h2>Login</h2>
	<a class="button secondary" href="index.php">Home</a>
</div>
<?php if ($errors): ?>
<div class="errors"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
<?php endif; ?>
<form method="post">
	<label>Username or Email<br><input type="text" name="username_or_email" required></label><br>
	<label>Password<br><input type="password" name="password" required></label><br>
	<button class="button" type="submit">Login</button>
</form>
<p>Don't have an account? <a class="button secondary" href="signup.php">Register</a></p>
</div>
</body>
</html>