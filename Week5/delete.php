<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$CourseID = filter_var($_GET['CourseID'] ?? '', FILTER_VALIDATE_INT);

if ($CourseID === false || $CourseID < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Image
     FROM Courses
     WHERE CourseID = :CourseID'
);

$stmt->execute(['CourseID' => $CourseID]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :CourseID');

        $del->execute(['CourseID' => $CourseID]);

        if (!empty($record['Image'])) {
            $path = __DIR__ . '/uploads/'. basename($record['Image']);

            if (is_file($path)) {unlink($path);}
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
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <nav>
        <a href="index.php" class="logo"> Student Learning </a> 

        <ul class="nav-links"> 
            <li><a href="index.php">Home</a></li>
            <li><a href="#subject">Subject</a></li>
            <li><a href="#help">Help</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="#account">Account</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
<?php if ($error): ?>
    <p class="error">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<h2>Delete Course</h2>

<p>Are you sure you want to delete <strong><?= htmlspecialchars($record['CourseName']) ?></strong>?</p>
<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
</form>
</main>

<footer id="contact">
    <p>Student Learning Resource Platform</p>
    <p class="footer-mail"><a href="#">learning@example.com</a></p>
    <small>Week 1 Workshop.</small>
  </footer>
</body>
</html>