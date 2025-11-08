<?php
require 'db.php';
if (!is_logged_in()) {
header('Location: login.php');
exit;
}
$uid = current_user_id();
$id = intval($_GET['id'] ?? 0);


// fetch
$stmt = $mysqli->prepare('SELECT id, title, content FROM posts WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->bind_param('ii', $id, $uid);
$stmt->execute();
$res = $stmt->get_result();
$post = $res->fetch_assoc();
if (!$post) {
header('Location: blog.php');
exit;
}


$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
if ($title && $content) {
$up = $mysqli->prepare('UPDATE posts SET title = ?, content = ?, updated_at = NOW() WHERE id = ? AND user_id = ?');
$up->bind_param('ssii', $title, $content, $id, $uid);
$up->execute();
header('Location: blog.php');
exit;
} else {
$errors[] = 'All fields required.';
}
}
?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Post</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
<h2>Edit Post</h2>
<?php if ($errors): ?>
<div class="errors"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
<?php endif; ?>
<form method="post">
	<label>Title<br><input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required></label><br>
	<label>Content<br><textarea name="content" rows="6" required><?php echo htmlspecialchars($post['content']); ?></textarea></label><br>
	<button type="submit">Save</button>
	<a class="button" href="blog.php">Cancel</a>
</form>
</div>
</body>
</html>