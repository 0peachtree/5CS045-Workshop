<?php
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
