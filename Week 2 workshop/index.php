<?php
require_once __DIR__ . '/functions.php';

$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Learn HTML and CSS from scratch and create your first responsive website.",
        "image" => "images/html.svg",
        "alt" => "HTML and CSS illustration",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "PHP Fundamentals",
        "description" => "Build dynamic web pages using PHP variables, arrays, and functions.",
        "image" => "images/php.svg",
        "alt" => "PHP programming illustration",
        "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
        "title" => "JavaScript DOM",
        "description" => "Make web pages interactive by learning JavaScript and the DOM.",
        "image" => "images/js.svg",
        "alt" => "JavaScript illustration",
        "category" => ["Level" => "Intermediate", "Length" => "5 weeks"]
    ],
    [
        "title" => "Database Design",
        "description" => "Understand tables, relationships, SQL queries, and MySQL basics.",
        "image" => "images/sql.svg",
        "alt" => "Database illustration",
        "category" => ["Level" => "Intermediate", "Length" => "4 weeks"]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="header-content">
        <p class="eyebrow">LEARN • PRACTISE • GROW</p>
        <h1>Student Learning Hub</h1>
        <p>Your simple place to discover courses and build new skills.</p>
    </div>
</header>

<nav class="main-nav" aria-label="Main navigation">
    <a href="#all-courses">All Courses</a>
    <a href="#beginner">Beginner Courses</a>
    <a href="#summary">Course Summary</a>
</nav>

<main class="container">
    <section class="section intro">
        <h2>Welcome to your learning journey</h2>
        <p>Explore beginner and intermediate courses in web development, programming, and databases. Choose a topic and learn step by step.</p>
    </section>

    <section class="section" id="all-courses">
        <h2>All Courses</h2>
        <div class="card-grid">
            <?php foreach ($featuredCourses as $course): ?>
                <article class="card">
                    <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                    <div class="card-body">
                        <div class="badges">
                            <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                            <span class="badge length"><?= htmlspecialchars($course["category"]["Length"]) ?></span>
                        </div>
                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                        <p><?= htmlspecialchars($course["description"]) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section" id="beginner">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
            <?php foreach ($beginnerCourses as $course): ?>
                <article class="card">
                    <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                    <div class="card-body">
                        <div class="badges">
                            <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                            <span class="badge length"><?= htmlspecialchars($course["category"]["Length"]) ?></span>
                        </div>
                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                        <p><?= htmlspecialchars($course["description"]) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section summary-section" id="summary">
        <h2>Courses at a Glance</h2>
        <div class="summary-box">
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                <?php endforeach; ?>
            </ul>
            <p class="total-time">Total study time: <strong><?= htmlspecialchars(formatDuration($totalWeeks)) ?></strong></p>
        </div>
    </section>
</main>

<footer class="site-footer">
    <p>&copy; <?= date("Y") ?> Student Learning Hub. Keep learning every day!</p>
</footer>
</body>
</html>
