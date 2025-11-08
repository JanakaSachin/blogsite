
<?php
require 'db.php';
if (is_logged_in()) {
    header('Location: blog.php');
    exit;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (!$username || !$email || !$password) {
        $errors[] = 'All fields are required.';
    }
    if ($password !== $password_confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Username or email already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $ins->bind_param('sss', $username, $email, $hash);
            if ($ins->execute()) {
                // use mysqli->insert_id to get the last inserted id
                $_SESSION['user_id'] = $mysqli->insert_id;
                $_SESSION['username'] = $username;
                header('Location: blog.php');
                exit;
            } else {
                $errors[] = 'Registration failed. Try again.';
            }
        }
    }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Blog.com - Register</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <h2>Register</h2>
    <?php if ($errors): ?>
      <div class="errors"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
    <?php endif; ?>
    <form method="post">
      <label>Username<br><input type="text" name="username" required></label><br>
      <label>Email<br><input type="email" name="email" required></label><br>
      <label>Password<br><input type="password" name="password" required></label><br>
      <label>Confirm Password<br><input type="password" name="password_confirm" required></label><br>
  <button class="button" type="submit">Register</button>
  <a class="button" href="login.php">Back to Login</a>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
  </div>
</body>
</html>

