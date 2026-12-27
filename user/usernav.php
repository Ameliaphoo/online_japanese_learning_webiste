<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "user_config.php";
require_once "../Config/Connection/db_connect.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CHIKARA</title>
  
</head>
<body>
<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <div class="logo-img">
                        <img src="../Config/assets/images/logo.png" alt="logo">
                    </div>
                    <div class="logo">
                        <a href="index.php">
                            <h1>CHIKARA</h1>
                        </a>
                    </div>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="courses.php">Courses</a></li>
                        <li><a href="documents.php">Documents</a></li>
                        <li><a href="community.php">Community</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li class="dropdown">
                                <a href="#" class="dropbtn"><i class="fa fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></a>
                                <div class="dropdown-content">
                               <a href="profile.php"> Profile</a>
                                    <a href="logout.php">Logout</a>
                                </div>
                            </li>
                        <?php else: ?>
                            <li><a href="login.php"><i class="fa fa-user-circle"></i> Login Account</a></li>
                        <?php endif; ?>
                    </ul>
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
</header>
</body>
</html>

