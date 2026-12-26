<?php

require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle, CourseImage
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $stmt = $pdo->prepare(
            'DELETE FROM Course WHERE CourseID = :id'
        );

        $stmt->execute(['id' => $id]);

        if (!empty($record['CourseImage'])) {

            $path = __DIR__ . '/uploads/'
                . basename($record['CourseImage']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());
        $error = 'This course could not be deleted.';

    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Delete Course - MyThirdTeacher</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

    <header>
        <h1>MyThirdTeacher</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add Course</a>
        </nav>
    </header>

    <main>

        <section>

            <h2>Delete Course</h2>

            <?php if ($error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <p>
                Are you sure you want to delete
                <strong><?= htmlspecialchars($record['CourseTitle']) ?></strong>?
            </p>

            <form method="post">
                <button type="submit">Yes, Delete</button>
                <a href="index.php">Cancel</a>
            </form>

        </section>

    </main>

</body>
</html>
