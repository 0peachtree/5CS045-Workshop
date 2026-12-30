<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';


$errors = [];
$CourseName = '';
$Description = '';
$CourseLevel = '';
$CourseLength = '';
$Image = null;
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
                $Image = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                $imagePath = __DIR__ . '/uploads/' . $Image;

                if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
                    $errors[] = 'The image could not be saved.';
                    $Image = null;
                    $imagePath = null;
                }
            }
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Courses
                (CourseName, Image, Description, AltImage, CourseLevel, CourseLength)
                VALUES
                (:CourseName, :Image, :Description, :AltImage, :CourseLevel, :CourseLength)'
            );

            $stmt->execute([
                'CourseName' => $CourseName,
                'Image' => $Image,
                'Description' => $Description,
                'AltImage' => $CourseName,
                'CourseLevel' => $CourseLevel,
                'CourseLength' => $CourseLength
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {unlink($imagePath);}

            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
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

<h2>Add Course</h2>

<form method="post" enctype="multipart/form-data">

    <label for="CourseName">Course Name</label>
    <input type="text" id="CourseName" name="CourseName" value="<?= htmlspecialchars($CourseName) ?>">

    <label for="Image">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="Image" name="Image" accept="image/jpeg,image/png,image/webp">

    <label for="Description">Description</label>
    <input type="text" id="Description" name="Description" value="<?= htmlspecialchars($Description) ?>">

    <label for="CourseLevel">Course Level</label>
    <select name="CourseLevel" id="CourseLevel" required>
        <option value="">Select Course Level</option>
        <option value="Easy" <?= (($_POST['CourseLevel'] ?? '') === 'Easy') ? 'selected' : '' ?>>Easy</option>
        <option value="Medium" <?= (($_POST['CourseLevel'] ?? '') === 'Medium') ? 'selected' : '' ?>>Medium</option>
        <option value="Hard" <?= (($_POST['CourseLevel'] ?? '') === 'Hard') ? 'selected' : '' ?>>Hard</option>
    </select>

    <label for="CourseLength">Course Length</label>
    <input type="text" id="CourseLength" name="CourseLength" value="<?= htmlspecialchars($CourseLength) ?>">

    <button type="submit">Add</button>

</form>
</main>
<footer id="contact">
    <p>Student Learning Resource Platform</p>
    <p class="footer-mail"><a href="#">learning@example.com</a></p>
    <small>Week 1 Workshop.</small>
  </footer>
</body>
</html>




