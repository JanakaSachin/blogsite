<?php
require 'functions.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
  header('Location: index.php');
  exit;
}

$stmt = $mysqli->prepare('SELECT p.id, p.user_id, p.title, p.content, p.created_at, p.updated_at, u.username FROM posts p JOIN users u ON p.user_id = u.id WHERE p.id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$post = $res->fetch_assoc();
if (!$post) {
  header('Location: index.php');
  exit;
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($post['title']); ?></title>
  <link rel="stylesheet" href="assets/style.css">
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body>
  <div class="container">
    <header>
      <div>
        <h1><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="muted">by <?php echo htmlspecialchars($post['username']); ?> • <?php echo htmlspecialchars($post['created_at']); ?></div>
      </div>
      <div class="nav-actions">
        <a class="button secondary" href="index.php">Back</a>
      </div>
    </header>

    <article class="card" style="margin-top:18px;">
      <div class="meta">Published: <?php echo htmlspecialchars($post['created_at']); ?></div>
      <div class="post-content">
        <?php echo nl2br(htmlspecialchars($post['content'])); ?>
      </div>
      <div style="margin-top:18px;" class="actions">
        <?php if (is_logged_in() && current_user_id() === (int)$post['user_id']): ?>
          <a href="edit_post.php?id=<?php echo $post['id']; ?>">Edit</a>
          <a class="delete" href="delete_post.php?id=<?php echo $post['id']; ?>" onclick="return confirm('Delete this post?');">Delete</a>
        <?php endif; ?>
      </div>
    </article>
  </div>
</body>
</html>
