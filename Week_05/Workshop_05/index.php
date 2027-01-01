
<?php
  require_once __DIR__ . '/session_config.php';
  require_once 'functions.php';
  require_once 'connect.php';

$search = input($_GET, 'q');
$filter = input($_GET, 'filter');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'course_name LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if (in_array($filter, LEVELS, true)) {
    $where[] = 'difficulty_level = :filter';
    $params['filter'] = $filter;
} else {
    $filter = '';
}

$messages = ['added' => 'Course added.', 'updated' => 'Course updated.', 'deleted' => 'Course deleted.'];
$message = $messages[input($_GET, 'status')] ?? '';

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare('SELECT COUNT(*) FROM courses' . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT course_id, course_name, description, difficulty_level, duration_weeks, is_featured, course_image
        FROM courses' . $whereSql . '
        ORDER BY course_id DESC
        LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$featuredCourses = array_map('toCourse', $stmt->fetchAll());

// The sections below use every course, not only the current page.
$allCourses = array_map('toCourse', $pdo->query('SELECT * FROM courses ORDER BY course_id')->fetchAll());

$beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks      = getTotalWeeks($allCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>StudyShelf — Student Learning Resources</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="site-header">
    <div class="brand">STUDY-DOT</div>
    <nav class="site-nav" aria-label="Resource sections">
      <a href="#subjects">Subjects</a>
      <a href="#courses">Courses</a>
      <a href="#guides">Study Guides</a>
      <a href="#media-archive">Lectures &amp; Media</a>
      <a href="#notices">Notices</a>
      <a href="add.php">Add Course</a>
    </nav>
  </header>

  <div class="main-layout">
    <main>
      <section id="subjects" class="section-box">
        <h1>Academic Resource Hub</h1>
        <p>
          Course notes, revision sheets, reading lists, and recorded walkthroughs gathered
          in one place for self-study and exam prep.
        </p>

        <figure class="hero-photo">
          <img src="https://images.pexels.com/photos/574077/pexels-photo-574077.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1000"
               alt="Person writing HTML code on a laptop" width="1000" height="667" loading="lazy"
               onerror="this.parentNode.style.display='none'" />
        </figure>

        <div class="subject-row">
          <article class="subject-item">
            <img class="subject-photo" src="https://images.pexels.com/photos/270404/pexels-photo-270404.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=600"
                 alt="HTML code displayed on a computer monitor" width="600" height="400" loading="lazy"
                 onerror="this.style.display='none'" />
            <h2>Web Technologies &amp; Markup</h2>
            <p>
              Core reference notes on structuring documents cleanly, linking pages, and
              organizing readable content for learners.
            </p>
            <ul>
              <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML">MDN HTML Reference</a></li>
              <li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS">MDN CSS Reference</a></li>
              <li><a href="https://web.dev/learn/design">Responsive Design Basics</a></li>
            </ul>
          </article>

          <article class="subject-item">
            <img class="subject-photo" src="https://images.pexels.com/photos/577585/pexels-photo-577585.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=600"
                 alt="Programming code on a laptop screen" width="600" height="400" loading="lazy"
                 onerror="this.style.display='none'" />
            <h2>Databases &amp; Data Modeling</h2>
            <p>
              Revision checklists for entity-relationship diagrams, normalization rules,
              and writing clear SQL queries without guesswork.
            </p>
            <ul>
              <li>1NF, 2NF, and 3NF quick examples</li>
              <li>Primary vs. foreign key relationships</li>
              <li>SELECT, JOIN, and GROUP BY practice sets</li>
            </ul>
          </article>
        </div>
      </section>

      <section id="courses" class="section-box">
        <h2>Featured Courses</h2>
        <?php if ($message !== ''): ?><p class="form-success" role="status"><?= e($message) ?></p><?php endif; ?>
        <form class="search-panel" method="get" action="index.php#courses">
            <label class="sr-only" for="q">Search courses</label>
            <input type="search" id="q" name="q" placeholder="Search by course title..."
                   value="<?= e($search) ?>">
            <label class="sr-only" for="filter">Filter courses</label>
            <select id="filter" name="filter">
                <option value="">All levels</option>
                <?php foreach (LEVELS as $option): ?>
                    <option <?= $filter === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="primary-button" type="submit">Search</button>
            <a class="secondary-button" href="index.php">Reset</a>
        </form>
        <?php if (!$featuredCourses): ?><p>No records found.</p><?php endif; ?>
        <div class="course-grid">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="course-card">
            <?php if ($course["image"] !== ''): ?><img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" /><?php endif; ?>
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["description"]) ?></p>
            <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
            <span class="tag tag-length"><?= htmlspecialchars($course["category"]["Length"]) ?></span>
            <div class="product-actions">
              <a class="secondary-button" href="edit.php?id=<?= $course['id'] ?>">Edit</a>
              <a class="danger-button" href="delete.php?id=<?= $course['id'] ?>">Delete</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
        <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Course pages">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a class="<?= $i === $page ? 'active' : '' ?>" href="<?= e('index.php?' . http_build_query(array_filter(['page' => $i, 'q' => $search, 'filter' => $filter], fn($v) => $v !== '')) . '#courses') ?>"><?= $i ?></a>
          <?php endfor; ?>
        </nav>
        <?php endif; ?>
      </section>

      <section id="beginner" class="section-box">
        <h2>Beginner Courses</h2>
        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="course-card">
            <?php if ($course["image"] !== ''): ?><img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" /><?php endif; ?>
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["description"]) ?></p>
            <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
            <span class="tag tag-length"><?= htmlspecialchars($course["category"]["Length"]) ?></span>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance" class="section-box">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <section id="guides" class="section-box">
        <h2>Exam &amp; Assignment Prep</h2>
        <article class="guide-note">
          <h3>How to Structure Revision Notes</h3>
          <p>
            Break each topic into short definitions, one worked example, and common exam
            traps. Reviewing one short summary sheet before practice problems helps spot
            gaps faster than rereading full slide decks.
          </p>
        </article>
        <article class="guide-note">
          <h3>Lab Submission Checklist</h3>
          <p>
            Check file names, relative paths for images and media, and mobile/desktop
            viewing before uploading your completed workshop folder to
            <code>~/workshops/week2/</code> on
            <a href="https://fullstack.bicnepal.edu.np/guide">fullstack.bicnepal.edu.np</a>.
          </p>
        </article>
      </section>

      <section id="media-archive" class="section-box">
        <h2>Lectures, Diagrams &amp; Audio</h2>
        <p>
          Visual aids and recorded study sessions to pair with written notes.
        </p>

        <figure class="media-card">
          <img src="assets/images/network-flow.png" alt="Diagram showing a student browser requesting a webpage from a web server" />
          <figcaption>Figure 1: Client-server request and response cycle during page load.</figcaption>
        </figure>

        <figure class="media-card">
          <img src="assets/images/study-plan.png" alt="Weekly revision schedule showing study blocks and practice sessions" />
          <figcaption>Figure 2: Sample weekly study schedule balancing theory and practice.</figcaption>
        </figure>

        <div class="media-players">
          <div class="video-block">
            <p class="audio-label">Lecture video (YouTube)</p>
            <div class="video-embed">
              <iframe src="https://www.youtube.com/embed/a_iQb1lnAEQ"
                title="Learn HTML and CSS - Full Course for Beginners (freeCodeCamp.org)"
                allow="accelerometer; encrypted-media; picture-in-picture; fullscreen"
                allowfullscreen loading="lazy"></iframe>
            </div>
          </div>

          <div class="audio-block">
            <p class="audio-label">Revision audio</p>
            <audio controls preload="metadata">
              <source src="assets/audio/revision-audio.mp3" type="audio/mpeg" />
              Your browser does not support the HTML5 audio element.
            </audio>
          </div>
        </div>
      </section>
    </main>

    <aside id="notices" class="sidebar-box">
      <h2>Course Notices</h2>
      <p><strong>Week 2 Workshop:</strong> Store course data in PHP arrays, use array functions, and move reusable code into functions.php.</p>
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#subjects">Browse Subjects</a></li>
        <li><a href="#courses">Featured Courses</a></li>
        <li><a href="#beginner">Beginner Courses</a></li>
        <li><a href="#guides">Revision Guides</a></li>
        <li><a href="#media-archive">Watch &amp; Listen</a></li>
      </ul>
    </aside>
  </div>

  <footer class="site-footer">
    <p>STUDY-DOT &mdash; Student Learning Resource Platform (5CS045 Week 2)</p>
  </footer>
</body>
</html>
