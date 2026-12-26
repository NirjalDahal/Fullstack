<?php

require "auth_check.php";
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = ' FROM Course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.CourseTitle, m.Description, m.Level,
               m.DurationWeeks, m.CourseImage'
    . $fromSql . $whereSql
    . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$courses = $stmt->fetchAll();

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
            <a href="add.php">Add Course</a>
            <a href="logout.php">Logout</a>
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

                    <form method="get" action="index.php">

                        <label for="q">Search Courses</label>
                        <input
                            type="text"
                            id="q"
                            name="q"
                            placeholder="Search by course title"
                            value="<?= htmlspecialchars($search) ?>"
                        >

                        <label for="filter">Filter by Level</label>
                        <select name="filter" id="filter">

                            <option value="">All Levels</option>

                            <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>
                                Beginner
                            </option>

                            <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>
                                Intermediate
                            </option>

                        </select>

                        <button type="submit">Search</button>

                    </form>

                    <div class="resources">

                        <?php if (!$courses): ?>
                            <p>No records found.</p>
                        <?php endif; ?>

                        <?php foreach ($courses as $course): ?>

                            <article class="resource">

                                <?php if (!empty($course['CourseImage'])): ?>
                                    <img src="uploads/<?= htmlspecialchars(rawurlencode($course['CourseImage'])) ?>" alt="">
                                <?php endif; ?>

                                <h3><?= htmlspecialchars($course['CourseTitle']) ?></h3>

                                <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>

                                <span><?= htmlspecialchars($course['Level']) ?></span>

                                <p><?= htmlspecialchars((string) $course['DurationWeeks']) ?> weeks</p>

                                <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>

                                <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>

                            </article>

                        <?php endforeach; ?>

                    </div>

                    <div class="pagination">

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <a href="?q=<?= urlencode($search) ?>&filter=<?= urlencode($filter) ?>&page=<?= $i ?>"
                                <?= $page === $i ? 'class="active"' : '' ?>>
                                <?= $i ?>
                            </a>

                        <?php endfor; ?>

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
