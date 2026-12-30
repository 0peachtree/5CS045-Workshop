<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Image, Description, AltImage, CourseLevel, CourseLength
     FROM Courses
     ORDER BY CourseID DESC'
);

$stmt->execute();
$rows = $stmt->fetchAll();

$featuredCourses = [
				["title" => "Subject 1", "image" => "images/svg1.svg", "description" => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas euismod pharetra rutrum. In non laoreet diam. Donec interdum justo id ligula congue tincidunt.", "alt" => "img", "Level" => "Easy", "Length" => "4 Weeks"],
				["title" => "Subject 2", "image" => "images/svg1.svg", "description" => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas euismod pharetra rutrum. In non laoreet diam. Donec interdum justo id ligula congue tincidunt.", "alt" => "img", "Level" => "Easy", "Length" => "4 Weeks"],
				["title" => "Subject 3", "image" => "images/svg1.svg", "description" => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas euismod pharetra rutrum. In non laoreet diam. Donec interdum justo id ligula congue tincidunt.", "alt" => "img", "Level" => "Medium", "Length" => "24 Weeks"],
				["title" => "Subject 4", "image" => "images/svg1.svg", "description" => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas euismod pharetra rutrum. In non laoreet diam. Donec interdum justo id ligula congue tincidunt.", "alt" => "img", "Level" => "Hard", "Length" => "40 Weeks"],
				["title" => "Subject 5", "image" => "images/svg1.svg", "description" => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas euismod pharetra rutrum. In non laoreet diam. Donec interdum justo id ligula congue tincidunt.", "alt" => "img", "Level" => "Hard", "Length" => "40 Weeks"]
			];

$byLevel = getCoursesByLevel($featuredCourses, "Easy");
$summ = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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
	<section class="announcements">
		<h1>Announcements</h1>
		<article class="card-body">
			<p><spam>Announcement 1</spam></p>
			<audio controls src=""></audio>
			<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas euismod pharetra rutrum. In non laoreet diam. Donec interdum justo id ligula congue tincidunt.</p>

			<a href="#" class="card-link">Read More</a>
		</article>
		<article class="card-body">
			<p><spam>Announcement 2</spam></p>
			<figure>
				<img src="images/img1.jpg" alt="Announcement 2">
  				<figcaption>Announcement 2</figcaption>
			</figure>
			<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas euismod pharetra rutrum. In non laoreet diam. Donec interdum justo id ligula congue tincidunt.</p>
			<aside>Lorem ipsum dolor sit amet, consectetur adipiscing elit. </aside>

			<a href="#" class="card-link">Read More</a>
		</article>


	</section>

	<section class="subject-section" id="subject">
		<?php if (!$rows): ?>
				   <p>No records found.</p>
		<?php endif; ?>
		<h1>Subjects</h1>
		<div class="subject">
			<?php foreach ($rows as $row): ?>
			<article class="card-body">
				<?php if (!empty($row['Image'])): ?>
          			 <img src="uploads/<?= rawurlencode($row['Image']) ?>" alt="<?= htmlspecialchars($row['AltImage'] ?? '') ?>">
          		<?php endif; ?>
				<p><?= htmlspecialchars($row["CourseName"]) ?></p>
				<p><?=  htmlspecialchars($row['Description'] ?? '')?></p>
				<?php if (isset($_SESSION['user_id'])): ?>
                <a href="edit.php?CourseID=<?= urlencode($row['CourseID']) ?>">Edit</a>

				<a href="delete.php?CourseID=<?= urlencode($row['CourseID']) ?>">Delete</a>
           		 <?php endif; ?>
				
				<a href="class.php" class="card-link">Enter Course</a>
			</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section>
	<h1>Featured Course</h1>
	<h2> Beginner Courses </h2>
	<div class="subject">
		<?php foreach ($byLevel as $class): ?>
			<article class="card-body">
				<img src="<?= $class["image"] ?>" alt="<?= $class["alt"] ?>">
				<p><?= $class["title"] ?></p>
				<p><?= $class["description"] ?></p>

				<a href="class.php" class="card-link">Enter Course</a>
			</article>
			<?php endforeach; ?>
		</div>
	</section>
	<section >
	<h2> Course List</h2>
			<ul class="course-list">
				<?php foreach ($summ as $class): ?>
				<li><?= $class ?></li>
				<?php endforeach; ?>
			</ul>
			<p>Total study time: <?= $totalWeeks ?> weeks</p>

	</section>

</main>
<footer id="contact">
    <p>Student Learning Resource Platform</p>
    <p class="footer-mail"><a href="#">learning@example.com</a></p>
    <small>Week 1 Workshop.</small>
  </footer>
</body>
</html>