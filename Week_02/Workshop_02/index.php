
<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Web Development Basics",
      "description" => "Structure pages with HTML and style them with CSS from scratch.",
      "image" => "media/network-flow.png",
      "alt" => "Diagram showing a browser requesting a webpage from a web server",
      "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title" => "Database Design Essentials",
      "description" => "Entity-relationship diagrams, normalization and clear SQL queries.",
      "image" => "media/study-plan.png",
      "alt" => "Weekly study schedule with theory and practice blocks",
      "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ],
    [
      "title" => "PHP for Beginners",
      "description" => "Variables, arrays and functions: your first dynamic pages.",
      "image" => "media/network-flow.png",
      "alt" => "Diagram of a server processing a PHP request",
      "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
    ],
    [
      "title" => "Responsive Layouts with Flexbox & Grid",
      "description" => "Build layouts that adapt from phones to wide desktop screens.",
      "image" => "media/study-plan.png",
      "alt" => "Layout plan showing flexible content blocks",
      "category" => ["Level" => "Intermediate", "Length" => "1 week"]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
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
    <div class="brand">StudyShelf</div>
    <nav class="site-nav" aria-label="Resource sections">
      <a href="#subjects">Subjects</a>
      <a href="#courses">Courses</a>
      <a href="#guides">Study Guides</a>
      <a href="#media-archive">Lectures &amp; Media</a>
      <a href="#notices">Notices</a>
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

        <div class="subject-row">
          <article class="subject-item">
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
        <div class="course-grid">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="course-card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" />
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["description"]) ?></p>
            <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
            <span class="tag tag-length"><?= htmlspecialchars($course["category"]["Length"]) ?></span>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner" class="section-box">
        <h2>Beginner Courses</h2>
        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="course-card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" />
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
          <img src="media/network-flow.png" alt="Diagram showing a student browser requesting a webpage from a web server" />
          <figcaption>Figure 1: Client-server request and response cycle during page load.</figcaption>
        </figure>

        <figure class="media-card">
          <img src="media/study-plan.png" alt="Weekly revision schedule showing study blocks and practice sessions" />
          <figcaption>Figure 2: Sample weekly study schedule balancing theory and practice.</figcaption>
        </figure>

        <div class="media-players">
          <video controls width="360">
            <source src="media/lecture-overview.mp4" type="video/mp4" />
            Your browser does not support the HTML5 video element.
          </video>

          <div class="audio-block">
            <p class="audio-label">Revision audio</p>
            <audio controls>
              <source src="media/revision-audio.mp3" type="audio/mpeg" />
              Your browser does not support the HTML5 audio element.
            </audio>
            <p class="audio-label">Revision audio (YouTube)</p>
            <iframe class="yt-audio" src="https://www.youtube.com/embed/xuP4g7IDgDM"
              title="Revision audio from YouTube" allow="encrypted-media" loading="lazy"></iframe>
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
    <p>StudyShelf &mdash; Student Learning Resource Platform (5CS045 Week 2)</p>
  </footer>
</body>
</html>
