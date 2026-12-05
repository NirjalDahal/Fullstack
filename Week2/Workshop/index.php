
<?php

require_once 'functions.php';
require_once 'functions.php';

$resources = [
    [
        'title' => 'HTML Basics',
        'description' => 'Learn HTML elements and page structure.',
        'image' => 'images/html.webp',
        'alt' => 'HTML code on a screen',
        'category' => [
            'Level' => 'Beginner',
            'Length' => '6 weeks'
        ]
    ],
    [
        'title' => 'CSS Guide',
        'description' => 'Learn styling, Flexbox and Grid.',
        'image' => 'images/css.webp',
        'alt' => 'CSS code on a screen',
        'category' => [
            'Level' => 'Beginner',
            'Length' => '4 weeks'
        ]
    ],
    [
        'title' => 'JavaScript Basics',
        'description' => 'Learn the basics of JavaScript.',
        'image' => 'images/js.webp',
        'alt' => 'JavaScript code on a screen',
        'category' => [
            'Level' => 'Intermediate',
            'Length' => '5 weeks'
        ]
    ],
    [
        'title' => 'PHP Basics',
        'description' => 'Understand PHP and server-side programming.',
        'image' => 'images/php.webp',
        'alt' => 'PHP programming code',
        'category' => [
            'Level' => 'Intermediate',
            'Length' => '4 weeks'
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($resources, 'Beginner');

$courseSummaries = getCourseSummaries($resources);

$totalWeeks = getTotalWeeks($resources);

?>

<!DOCTYPE html>
<html>

<head>
    <title>MyThirdTeacher</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

    <header>
        <h1>MyThirdTeacher</h1>

        <nav>
            <a href="#home">Home</a>
            <a href="#classroom">Classroom</a>
            <a href="#subjects">Subjects</a>
            <a href="#resources">Resources</a>
            <a href="#help">Help</a>
        </nav>
    </header>

    <main id="home">

        <section id="classroom">
            <h2>Features</h2>

            <div class="features">

                <article>
                    <h3>Learn / Revise</h3>
                    <p>Revise any topic that you have already learned.</p>
                </article>

                <article>
                    <h3>Assignments and Contents</h3>
                    <p>Get and review assignments and other classroom materials.</p>
                </article>

                <article>
                    <h3>Socialise</h3>
                    <p>Socialise with other members of your community.</p>
                </article>

                <article>
                    <h3>Test Yourself</h3>
                    <p>Assess yourself and check how much you have learned.</p>
                </article>

            </div>
        </section>

        <div class="main-content">

            <div class="left-content">

                <section id="subjects">
                    <h2>Subjects</h2>

                    <ul>
                        <li>Computer Science</li>
                        <li>Mathematics</li>
                        <li>Physics</li>
                        <li>Chemistry</li>
                    </ul>
                </section>

                <section id="resources">
                    <h2>Learning Resources</h2>

                    <div class="resources">

                        <?php foreach ($resources as $resource): ?>

                            <article class="resource">

                                <img src="<?= $resource['image'] ?>" alt="<?= $resource['alt'] ?>">

                                <h3><?= $resource['title'] ?></h3>

                                <p><?= $resource['description'] ?></p>

                                <span><?= $resource['category']['Level'] ?></span>

                            </article>

                        <?php endforeach; ?>

                    </div>

                    <h3>Video Lesson</h3>

                    <video width="300" controls>
                        <source src="books.mp4" type="video/mp4">
                    </video>

                    <h3>Audio Lesson</h3>

                    <audio controls>
                        <source src="books.mp3" type="audio/mpeg">
                    </audio>

                </section>

                <section>
                    <h2>Beginner Courses</h2>

                    <div class="resources">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="resource">

                                <img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">

                                <h3><?= $course['title'] ?></h3>

                                <p><?= $course['description'] ?></p>

                                <span><?= $course['category']['Level'] ?></span>

                            </article>

                        <?php endforeach; ?>

                    </div>
                </section>

                <section>
                    <h2>Course at a glance</h2>

                    <ul>
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= $summary ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section>
                    <h2>Total Study Time</h2>

                    <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
                </section>

            </div>

            <aside id="help">
                <h2>Announcements</h2>
                <p>Welcome to our learning platform.</p>

                <h3>Study Tips</h3>

                <ul>
                    <li>Study daily.</li>
                    <li>Take notes.</li>
                    <li>Practice regularly.</li>
                </ul>

                <h3>Useful Links</h3>
                <a href="https://www.w3schools.com/">W3 School</a>
            </aside>

        </div>

    </main>

    <footer>
        <p>© 2026 MyThirdTeacher. All Rights Reserved.</p>
    </footer>

</body>
</html>
