<?php

// Formats a number of weeks as text: 1 => "1 week", 6 => "6 weeks"
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level (e.g. "Beginner")
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// Builds a list of "Title (Length)" text lines
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    $courses
  );
}

// Adds up all course lengths and returns a number
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}

// ---- Workshop 4 helpers ----

// Week 2 images live in assets/; uploaded images live in uploads/.
function courseImageSrc(string $image): string
{
    return str_starts_with($image, 'assets/') ? $image : 'uploads/' . rawurlencode(basename($image));
}

// Turns a database row into the Week 2 course array shape.
function toCourse(array $row): array
{
    return [
        'id' => (int) $row['course_id'],
        'title' => $row['course_name'],
        'description' => $row['description'] ?? '',
        'image' => $row['course_image'] ? courseImageSrc($row['course_image']) : '',
        'alt' => $row['course_name'],
        'category' => ['Level' => $row['difficulty_level'], 'Length' => formatDuration((int) $row['duration_weeks'])],
    ];
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirectToCourses(string $status = ''): never
{
    header('Location: index.php' . ($status !== '' ? '?status=' . $status : '') . '#courses');
    exit;
}

function validCourseId(mixed $value): int|false
{
    $id = filter_var($value, FILTER_VALIDATE_INT);
    return ($id !== false && $id > 0) ? $id : false;
}

function uploadCourseImage(?array $file, array &$errors): ?string
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        $errors[] = 'File is too large. Maximum size is 2 MB.';
        return null;
    }

    if (!is_uploaded_file($file['tmp_name'] ?? '')) {
        $errors[] = 'Please choose a valid image file.';
        return null;
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $uploadDirectory = __DIR__ . '/uploads';

    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
        $errors[] = 'The upload folder is not available.';
        return null;
    }

    if (!move_uploaded_file($file['tmp_name'], $uploadDirectory . '/' . $filename)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }

    return $filename;
}

function removeCourseImage(?string $filename): void
{
    if ($filename === null || $filename === '') {
        return;
    }

    $safeName = basename($filename);
    $path = __DIR__ . '/uploads/' . $safeName;

    if (is_file($path)) {
        unlink($path);
    }
}

const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

// Reads a text value; anything that is not a string (e.g. q[]=x) becomes ''.
function input(array $source, string $key): string
{
    return is_string($source[$key] ?? null) ? trim($source[$key]) : '';
}

// Shared by add.php and edit.php. Matches the courses table.
function validateCourse(string $title, string $description, string $level, string $weeks): array
{
    $errors = [];
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Course title is required and must be 150 characters or fewer.';
    }
    if (mb_strlen($description) > 1000) {
        $errors[] = 'Description must be 1000 characters or fewer.';
    }
    if (!in_array($level, LEVELS, true)) {
        $errors[] = 'Choose a level from the list.';
    }
    if (filter_var($weeks, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 104]]) === false) {
        $errors[] = 'Duration must be a whole number from 1 to 104 weeks.';
    }
    return $errors;
}
