<?php

require 'auth_check.php';
require __DIR__ . '/connect.php';


$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle, Description, Level, DurationWeeks, CourseImage
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$title = $record['CourseTitle'];
$description = $record['Description'];
$level = $record['Level'];
$duration = $record['DurationWeeks'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $duration = trim($_POST['duration'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Course title is required and must not exceed 100 characters.';
    }

    if ($level === '' || mb_strlen($level) > 30) {
        $errors[] = 'Level is required and must not exceed 30 characters.';
    }

    $durationNumber = filter_var($duration, FILTER_VALIDATE_INT);

    if ($durationNumber === false || $durationNumber < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET CourseTitle = :title,
                     Description = :description,
                     Level = :level,
                     DurationWeeks = :duration,
                     CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'duration' => $durationNumber,
                'image' => $imageFile,
                'id' => $id
            ]);

            if ($imageFile !== null && !empty($record['CourseImage'])) {

                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['CourseImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Course - MyThirdTeacher</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

    <header>
        <h1>MyThirdTeacher</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add Course</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>

        <section>
            <h2>Edit Course</h2>

            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">

                <label for="title">Course Title</label>
                <input type="text" id="title" name="title"
                    value="<?= htmlspecialchars($title) ?>">

                <label for="description">Description</label>
                <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

                <label for="level">Level</label>
                <input type="text" id="level" name="level"
                    value="<?= htmlspecialchars($level) ?>">

                <label for="duration">Duration (Weeks)</label>
                <input type="number" id="duration" name="duration"
                    value="<?= htmlspecialchars((string) $duration) ?>">

                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file"
                    accept="image/jpeg,image/png,image/webp">

                <button type="submit">Save Changes</button>

            </form>

        </section>

    </main>

</body>
</html>
