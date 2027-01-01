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
    'SELECT course_id, course_name, description, difficulty_level, duration_weeks, course_image
     FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    http_response_code(404);
    exit('Record not found.');
}

$title = $course['course_name'];
$description = $course['description'] ?? '';
$level = $course['difficulty_level'];
$weeks = (string) $course['duration_weeks'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = input($_POST, 'title');
    $description = input($_POST, 'description');
    $level = input($_POST, 'level');
    $weeks = input($_POST, 'weeks');
    $errors = validateCourse($title, $description, $level, $weeks);

    $newImage = null;
    if (!$errors) {
        $newImage = uploadCourseImage($_FILES['file'] ?? null, $errors);
    }

    if (!$errors) {
        try {
            if ($newImage !== null) {
                $update = $pdo->prepare(
                    'UPDATE courses
                     SET course_name = :title, description = :description, difficulty_level = :level, duration_weeks = :weeks, is_beginner = :beginner, course_image = :image
                     WHERE course_id = :id'
                );
                $update->execute([
                    'title' => $title,
                    'description' => $description,
                    'level' => $level,
                    'weeks' => $weeks,
                    'beginner' => $level === 'Beginner' ? 1 : 0,
                    'image' => $newImage,
                    'id' => $id,
                ]);
                removeCourseImage($course['course_image']);
            } else {
                $update = $pdo->prepare(
                    'UPDATE courses
                     SET course_name = :title, description = :description, difficulty_level = :level, duration_weeks = :weeks, is_beginner = :beginner
                     WHERE course_id = :id'
                );
                $update->execute([
                    'title' => $title,
                    'description' => $description,
                    'level' => $level,
                    'weeks' => $weeks,
                    'beginner' => $level === 'Beginner' ? 1 : 0,
                    'id' => $id,
                ]);
            }
            redirectToCourses('updated');
        } catch (PDOException $e) {
            removeCourseImage($newImage);
            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit course | StudyShelf</title>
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
        <h1>Edit course</h1>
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


            <?php if (!empty($course['course_image'])): ?>
                <p class="current-image-label">Current image</p>
                <img class="current-product-image"
                     src="<?= e(courseImageSrc($course['course_image'])) ?>"
                     alt="<?= e($course['course_name']) ?>">
            <?php endif; ?>

            <label for="file">Replace image <span>(JPG, PNG or WEBP · maximum 2 MB)</span></label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
            <p class="field-help">Leave this empty to keep the current image.</p>

            <div class="form-actions">
                <button class="primary-button" type="submit">Save changes</button>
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
