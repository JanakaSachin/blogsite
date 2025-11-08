<?php

require 'db.php';
if (!is_logged_in()) {
		header('Location: login.php');
		exit;
}

$user_id = current_user_id();

// flash message support
$flash = $_SESSION['flash'] ?? null;
$flash_type = $_SESSION['flash_type'] ?? null;
unset($_SESSION['flash'], $_SESSION['flash_type']);

// fetch posts for the current user
$posts = [];
$stmt = $mysqli->prepare('SELECT p.id, p.title, p.content, p.created_at, p.updated_at, u.username FROM posts p JOIN users u ON p.user_id = u.id WHERE p.user_id = ? ORDER BY p.created_at DESC');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) $posts[] = $row;
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>blog.com - Dashboard</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
	<header>
			<div>
				<h1>Blog.com</h1>
				<div class="muted">Signed in as <?php echo htmlspecialchars($_SESSION['username']); ?></div>
			</div>
		<div class="nav-actions">
			<a class="button secondary" href="index.php">Home</a>
			<form action="delete_account.php" method="post" style="display:inline;margin:0;padding:0;" onsubmit="return confirm('Delete your account and all posts? This action cannot be undone.');">
				<button type="submit" class="button danger">Delete Account</button>
			</form>
			<a class="button secondary" href="logout.php">Logout</a>
		</div>
	</header>

		<?php if ($flash): ?>
			<?php if ($flash_type === 'success'): ?>
				<div class="flash success"><?php echo htmlspecialchars($flash); ?></div>
			<?php else: ?>
				<div class="errors"><?php echo htmlspecialchars($flash); ?></div>
			<?php endif; ?>
		<?php endif; ?>

	<section class="flex" style="align-items:flex-start;gap:24px;margin-top:20px;">
		<div style="flex:1;min-width:260px;">
			<div class="card">
				<h2 style="margin-top:0">Create a new post</h2>
				<form action="create_post.php" method="post">
					<label>Title
						<input type="text" name="title" placeholder="Post title" required>
					</label>
					<label>Content
						<textarea name="content" placeholder="Write your post here..." required></textarea>
					</label>
					<div style="display:flex;gap:10px;align-items:center;margin-top:8px">
						<button class="button" type="submit">Publish</button>
						<span class="muted">Your posts are private to your account.</span>
					</div>
				</form>
			</div>
		</div>

		<div style="flex:2;">
			<h2>Your Posts</h2>
			<?php if (empty($posts)): ?>
				<div class="card muted">You haven't written any posts yet. Start with the form on the left.</div>
			<?php else: ?>
				<?php foreach ($posts as $post): ?>
					<article class="post">
						<h3><a href="view_post.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h3>
						<div class="meta">by <?php echo htmlspecialchars($post['username']); ?> • <?php echo htmlspecialchars($post['created_at']); ?></div>
						<p class="excerpt"><?php echo nl2br(htmlspecialchars(mb_strimwidth($post['content'], 0, 300, '...'))); ?></p>
						<div class="actions">
							<a href="edit_post.php?id=<?php echo $post['id']; ?>">Edit</a>
							<a class="delete" href="delete_post.php?id=<?php echo $post['id']; ?>" onclick="return confirm('Delete this post?');">Delete</a>
							<a href="view_post.php?id=<?php echo $post['id']; ?>">Read →</a>
						</div>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</section>

</div>
</body>
</html>