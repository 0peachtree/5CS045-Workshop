<header class="site-header">
    <nav>
        <a href="index.php" class="logo"> Student Learning </a> 

        <ul class="nav-links"> 
            <li><a href="index.php">Home</a></li>
            <li><a href="#subject">Subject</a></li>
            <li><a href="#help">Help</a></li>
            @if ($username)
                <li><a href="#account">Account</a></li>
                <li><a href="logout.php">Logout</a></li>
            @else
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            @endif
        </ul>
    </nav>
</header>
