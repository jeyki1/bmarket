<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPM Market | Beats & Production</title>
    <link rel="stylesheet" href="./styles/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div class="head-cont">
        <h2 class="head-title">PPM MARKET</h2>
        <div class="head-nav">
            <nav>
            <a href="index.php">Main</a>
            <a href="explore.php">Beats</a>
            <a href="about.php">About</a>
            <a href="prices.php">Prices</a>
            <?php if(!isset($_SESSION['user'])){ ?>
                <a href="login.php">Log In</a>
            <?php }else{ ?>
                <a href="basket.php">Basket</a>
                <?php if($_SESSION['user']['role'] == 2){ ?>
                    <a href="admin.php" >Admin-Panel</a>
                <?php } ?>
                <a href="./logout.php">Logout</a>
            <?php } ?>
        </nav>

        </div>
    </div>
</header>

