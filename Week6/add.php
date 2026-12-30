<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';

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

echo $blade->run('add', [
    'errors' => $errors,
    'CourseName' => $CourseName,
    'Description' => $Description,
    'CourseLevel' => $CourseLevel,
    'CourseLength' => $CourseLength
]);



