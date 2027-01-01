<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = validCourseId($_GET['id'] ?? '');
if ($id === false) {
    redirectToCourses();
}

$stmt = $pdo->prepare(
    'SELECT course_id, course_name, course_image
     FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    http_response_code(404);
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $delete = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $delete->execute(['id' => $id]);
        removeCourseImage($course['course_image']);
        redirectToCourses('deleted');
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted. It may be used by another record.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete course | StudyShelf</title>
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
      <a href="logout.php">Logout</a>
    </nav>
  </header>
<main class="form-page">
    <section class="section-box form-card">
        <h1>Delete course</h1>
        <?php if ($error !== ''): ?><p class="form-errors"><?= e($error) ?></p><?php endif; ?>
        <p>Are you sure you want to delete <strong><?= e($course['course_name']) ?></strong>?</p>
        <p class="field-help">This also deletes the course's weeks, labs, study guides and subject links. This cannot be undone.</p>
        <form method="post" class="form-actions">
            <button class="danger-button" type="submit">Yes, delete course</button>
            <a class="secondary-button" href="index.php">Cancel</a>
        </form>
    </section>
</main>
<footer class="site-footer">
    <p>STUDY-DOT &mdash; Student Learning Resource Platform (5CS045 Week 2)</p>
  </footer>
</body>
</html>
