<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | StudyShelf</title>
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
        <h1>Login</h1>
        <?php if ($error): ?>
            <p class="form-errors"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post" class="product-form">
            <input type="text" name="username" placeholder="Username">
            <input type="password" name="password" placeholder="Password">
            <button class="primary-button" type="submit">Login</button>
        </form>
        <p class="field-help">New here? <a href="register.php">Register</a></p>
    </section>
</main>
<footer class="site-footer">
    <p>STUDY-DOT &mdash; Student Learning Resource Platform (5CS045 Week 2)</p>
  </footer>
</body>
</html>
