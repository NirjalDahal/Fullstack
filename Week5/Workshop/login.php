<?php

require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([trim($_POST['username'] ?? '')]);

    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Login - MyThirdTeacher</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

    <header>
        <h1>MyThirdTeacher</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add Course</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <main>

        <section>
            <h2>Login</h2>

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

                <button type="submit">Login</button>

            </form>

        </section>

    </main>

</body>
</html>
