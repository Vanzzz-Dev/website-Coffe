<?php 
session_start();

$current_page = basename($_SERVER['PHP_SELF']);
if($current_page != 'login.php' && ! isset($_SESSION['user_logged_in'])){
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashbord</title>
    <link rel="stylesheet" href="../styles/bootstrap.min.css">
    <style>
        .slidebar{
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding-top: 56px;
        }
        .main-content{
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <a class="navbar-brand" href="dashbord.php">Kopi Kita Admin</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-label="Toggle navagation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <?php if(isset($_SESSION['user_logged_in'])): ?>
                <li class="nav-item"><a class="nav-link" href="logout.php"></a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <?php if(isset($_SESSION['user_logged_in'])): ?>
        <div class="container-fluid">
            <div class="row">
                <nav class="col-md-2 d-none d-md-block bg-light sidebar">
                    <div class="sidebar-sticky">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a href="dashbord.php" class="nav-link active">Dashbord</a>
                            </li>
                            <li class="nav-item">
                                <a href="menu.php" class="nav-link">Kelola Menu</a>
                            </li>
                            <li class="nav-item">
                                <a href="ulasan.php" class="nav-link">Kelola Ulasan</a>
                            </li>
                        </ul>
                    </div>
                </nav>

                <main role="main" class="col-md-9 ml-sm-auto col-lg-10 main-content">
                    <?php endif; ?>
                </main>
            </div>
        </div>
