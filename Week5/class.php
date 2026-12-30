<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Class</title>
	<link rel="stylesheet" href="classStyle.css">
</head>
<body>
<header class="site-header">
	<nav>
		<a href="index.php" class="logo"> Student Learning </a> 

		<ul class="nav-links"> 
			<li><a href="index.html"><a>Home </a></li>
			<li><a href="#subject"><a>Subject </a></li>
			<li><a href="#help"><a>Help </a></li>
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
	<section class="video-section">
		<video controls src=""></video>
		<div class="description">
			<p><span>Class 1</span> </p>
			<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas euismod pharetra rutrum. In non laoreet diam. Donec interdum justo id ligula congue tincidunt.</p>
		</div>
	</section>

	<div class="sidenav">
		<ul href="#" class="class">
			<li><a href="#class1"> Class 1  </a></li>
			<li><a href="#class2"> Class 2 </a></li>
			<li><a href="#class3"> Class 3 </a></li>
			<li><a href="#class4"> Class 4 </a></li>
			<li><a href="#class5"> Class 5 </a></li>
		</ul>
	</div>
	
</main>



<footer id="contact">
    <p>Student Learning Resource Platform</p>
    <p class="footer-mail"><a href="#">learning@example.com</a></p>
    <small>Week 1 Workshop.</small>
  </footer>

</body>
</html>