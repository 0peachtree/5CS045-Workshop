<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Image, Description, AltImage, CourseLevel, CourseLength
     FROM Courses
     ORDER BY CourseID DESC'
);

$stmt->execute();
$courses = $stmt->fetchAll();

$byLevel = getCoursesByLevel($courses, "Easy");
$summ = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);

echo $blade->run('index', [
    'Courses'    => $courses,
    'byLevel'    => $byLevel,
    'summ'       => $summ,
    'totalWeeks' => $totalWeeks,
]);