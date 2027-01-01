<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | StudyShelf</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="brand">STUDY-DOT</div>
    <nav class="site-nav" aria-label="Resource sections">
      <a href="index.php#subjects">Subjects</a>
      <a href="index.php#courses">Courses</a>
      <a href="index.php#guides">Study Guides</a>
      <a href="index.php#media-archive">Lectures &amp; Media</a>
      <a href="index.php#notices">Notices</a>
      <a href="add.php">Add Course</a>
    </nav>
  </header>
<main class="form-page">
    <section class="section-box form-card">
        <h1>Register</h1>
        <?php if ($error): ?>
            <p class="form-errors"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post" class="product-form">
            <input type="text" name="username" placeholder="Username">
            <input type="password" name="password" placeholder="Password">
            <button class="primary-button" type="submit">Register</button>
        </form>
        <p class="field-help">Already have an account? <a href="login.php">Login</a></p>
    </section>
</main>
<footer class="site-footer">
    <p>STUDY-DOT &mdash; Student Learning Resource Platform (5CS045 Week 2)</p>
  </footer>
</body>
</html>
