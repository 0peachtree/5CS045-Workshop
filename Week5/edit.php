<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$CourseID = filter_var($_GET['CourseID'] ?? '', FILTER_VALIDATE_INT);

if ($CourseID === false || $CourseID < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Image, Description, AltImage, CourseLevel, CourseLength
     FROM Courses
     WHERE CourseID = :CourseID'
);

$stmt->execute(['CourseID' => $CourseID]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$CourseName = $record['CourseName'];
$Description = $record['Description'];
$CourseLevel = $record['CourseLevel'];
$CourseLength = $record['CourseLength'];
$Image = $record['Image'];

$errors = [];
$imagePath = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $CourseName = trim($_POST['CourseName'] ?? '');
    $Description = trim($_POST['Description'] ?? '');
    $CourseLevel = trim($_POST['CourseLevel'] ?? '');
    $CourseLength = trim($_POST['CourseLength'] ?? '');

    if ($CourseName === '' || mb_strlen($CourseName) > 50) {
        $errors[] = 'Course name is required and must not exceed 50 characters.';
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $file = $_FILES['Image'] ?? null;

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
            } else {
                $imageFile = bin2hex(random_bytes(16)). '.' . $allowed[$mime];
                $imagePath = __DIR__ . '/uploads/' . $imageFile;

                if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
                    $errors[] = 'The image could not be saved.';
                    $imageFile = null;
                    $imagePath = null;
                }
            }
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseName = :CourseName,
                     Image = COALESCE(:Image, Image),
                     Description = :Description,
                     AltImage = :AltImage,
                     CourseLevel = :CourseLevel,
                     CourseLength = :CourseLength
                 WHERE CourseID = :CourseID'
            );

            $stmt->execute([
                'CourseID' => $CourseID,
                'CourseName' => $CourseName,
                'Image' => $imageFile,
                'Description' => $Description,
                'AltImage' => $CourseName,
                'CourseLevel' => $CourseLevel,
                'CourseLength' => $CourseLength
            ]);

            if ($imageFile !== null && !empty($record['Image'])) {
                $oldPath = __DIR__ . '/uploads/'. basename($record['Image']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {unlink($imagePath);}

            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Please try again.';
        }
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
<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h2>Edit Course</h2>

<form method="post" enctype="multipart/form-data">

    <label for="CourseName">Course Name</label>
    <input type="text" id="CourseName" name="CourseName" value="<?= htmlspecialchars($CourseName) ?>">

    <label for="Image">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="Image" name="Image"accept="image/jpeg,image/png,image/webp">

    <label for="Description">Description</label>
    <input type="text" id="Description" name="Description" value="<?= htmlspecialchars($Description) ?>">

    <label for="CourseLevel">Course Level</label>
    <select name="CourseLevel" id="CourseLevel" required>
        <option value="">Select Course Level</option>
        <option value="Easy" <?= (($CourseLevel ?? '') === 'Easy') ? 'selected' : '' ?>>Easy</option>
        <option value="Medium" <?= (($CourseLevel ?? '') === 'Medium') ? 'selected' : '' ?>>Medium</option>
        <option value="Hard" <?= (($CourseLevel ?? '') === 'Hard') ? 'selected' : '' ?>>Hard</option>
    </select>

    <label for="CourseLength">Course Length</label>
    <input type="text" id="CourseLength" name="CourseLength" value="<?= htmlspecialchars($CourseLength) ?>">

    <button type="submit">Save Changes</button>

</form>

</main>

<footer id="contact">
    <p>Student Learning Resource Platform</p>
    <p class="footer-mail"><a href="#">learning@example.com</a></p>
    <small>Week 1 Workshop.</small>
  </footer>
</body>
</html>

