<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$title = '';
$description = '';
$level = '';
$weeks = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = input($_POST, 'title');
    $description = input($_POST, 'description');
    $level = input($_POST, 'level');
    $weeks = input($_POST, 'weeks');
    $errors = validateCourse($title, $description, $level, $weeks);

    $image = null;
    if (!$errors) {
        $image = uploadCourseImage($_FILES['file'] ?? null, $errors);
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (course_name, description, difficulty_level, duration_weeks, is_featured, is_beginner, course_image)
                 VALUES (:title, :description, :level, :weeks, 1, :beginner, :image)'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'weeks' => $weeks,
                'beginner' => $level === 'Beginner' ? 1 : 0,
                'image' => $image,
            ]);
            redirectToCourses('added');
        } catch (PDOException $e) {
            removeCourseImage($image);
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add course | StudyShelf</title>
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
        <h1>Add a course</h1>
        <?php if ($errors): ?>
            <ul class="form-errors">
                <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="product-form">
            <label for="title">Course title</label>
            <input type="text" id="title" name="title" maxlength="150" required value="<?= e($title) ?>">

            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="1000" rows="4"><?= e($description) ?></textarea>

            <label for="level">Level</label>
            <select id="level" name="level" required>
                <option value="">Choose a level</option>
                <?php foreach (LEVELS as $option): ?>
                    <option <?= $level === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="weeks">Duration (weeks)</label>
            <input type="number" id="weeks" name="weeks" min="1" max="104" required value="<?= e($weeks) ?>">


            <label for="file">Course image <span>(JPG, PNG or WEBP · maximum 2 MB)</span></label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

            <div class="form-actions">
                <button class="primary-button" type="submit">Add course</button>
                <a class="secondary-button" href="index.php">Cancel</a>
            </div>
        </form>
    </section>
</main>
<footer class="site-footer">
    <p>STUDY-DOT &mdash; Student Learning Resource Platform (5CS045 Week 2)</p>
  </footer>
</body>
</html>
