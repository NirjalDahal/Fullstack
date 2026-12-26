<?php

require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } else {

        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Register - MyThirdTeacher</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

    <header>
        <h1>MyThirdTeacher</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add Course</a>
            <a href="login.php">Login</a>
        </nav>
    </header>

    <main>

        <section>
            <h2>Register</h2>

            <?php if ($error): ?>
                <p class="errors"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post">

                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                    placeholder="Username">

                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Password">

                <button type="submit">Register</button>

            </form>

        </section>

    </main>

</body>
</html>
