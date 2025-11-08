<?php
require 'functions.php';

// public front page showing recent posts
$user = current_user();

$posts = [];
$deleted_notice = isset($_GET['deleted']) ? true : false;
$stmt = $mysqli->prepare('SELECT p.id, p.title, p.content, p.created_at, u.username FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC');
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) $posts[] = $row;
?>

<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
		<title>Blog.com</title>
	<link rel="stylesheet" href="assets/style.css">
</head>
<body>
	<div class="container">
		<header>
			<div class="nav">
			<div class="brand">Blog.com</div>
				<nav class="nav-links">
					<a class="nav-link" href="index.php">Home</a>
					<?php if ($user): ?>
						<a class="nav-link" href="blog.php">Dashboard</a>
						<a class="button" href="logout.php">Logout</a>
					<?php else: ?>
						<a class="nav-link" href="login.php">Login</a>
						<a class="button" href="signup.php">Register</a>
					<?php endif; ?>
				</nav>
			</div>
		</header>

		<main style="margin-top:18px;">
			<section class="card">
				<h2 style="margin-top:0">Recent Posts</h2>
				<?php if (!empty(
					$deleted_notice
				)): ?>
					<div class="flash success">Your account has been deleted.</div>
				<?php endif; ?>
				<?php if (empty($posts)): ?>
					<div class="muted">No posts yet — try logging in and creating one.</div>
				<?php else: ?>
					<?php foreach ($posts as $post): ?>
						<article class="post">
							<h3><a href="view_post.php?id=<?php echo $post['id']; ?>"><?php echo esc($post['title']); ?></a></h3>
							<div class="meta">by <?php echo esc($post['username']); ?> • <?php echo esc($post['created_at']); ?></div>
							<p class="excerpt"><?php echo nl2br(esc(mb_strimwidth($post['content'],0,350,'...'))); ?></p>
							<div class="actions"><a href="view_post.php?id=<?php echo $post['id']; ?>">Read →</a></div>
						</article>
					<?php endforeach; ?>
				<?php endif; ?>
			</section>
		</main>
	</div>
</body>
</html>