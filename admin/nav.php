<?php 
session_start(); // Start session at the beginning of your PHP file

// Check if user is logged in
$isLoggedIn = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHIKARA</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <aside id="sidebar">
            <input type="checkbox" name="" id="toggler">
            <label for="toggler" class="toggle-btn">
                <i class="lni lni-grid-alt"></i>
            </label>
            <div class="logo-container">
            <img src="../Config/assets/images/logo.png" alt="CHIKARA    Logo" class="sidebar-logo">
            <h1 class="logo-name">CHIKARA</h1>
            </div>

            <ul class="sidebar-nav">
                <li class="sidebar-item">
                    <a href="userview.php" class="sidebar-link">
                        <i class="lni lni-user"></i>
                        <span>User</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="courseview.php" class="sidebar-link">
                        <i class="lni lni-agenda"></i>
                        <span>Course</span>
                    </a>
                </li>
                
                <li class="sidebar-item">
                    <a href="lesson.php" class="sidebar-link ">
                        <i class="lni lni-layout"></i>
                        <span>Lessons</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="orderview.php" class="sidebar-link">
                        <i class="lni lni-agenda"></i>
                        <span>Order</span>
                    </a>
                </li>
               
            <div class="sidebar-footer">
                <a href="logout.php" class="sidebar-link">
                    <i class="lni lni-exit"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>
        <div class="main">
            <div class="dashboard-navbar">
                <!-- <form action="#">
                    <div class="nav-search">
                        <input type="text" class="search-query" placeholder="Search...">
                        <button class="btn" type="button">Search</button>
                    </div> -->
                </form>
                <div class="navbar-content">
                    <ul class="main-nav">
                        <li class="user-link">
                            <a href="#">
                                <img src="account.png" alt="Profile" class="avatar">
                            </a>
                           
                        </li>
                    </ul>
                </div>
            </div>