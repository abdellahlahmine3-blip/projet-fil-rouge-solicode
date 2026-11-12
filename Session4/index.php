<?php require 'data.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hrayfi.</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">    
</head>
<body>
    <section class="header">
        <div class="logo">
            <img src="images/hrayfi-logo.png" alt="logo">
        </div>
        <div class="nav">
            <ul>
                <?php foreach ($menu as $item) : ?>
                    <li><a href="#"><?= $item ?></a></li>
                <?php endforeach; ?>
               <span class="log"><li><a href="#"> Log In</a></li></span>
               <span class="user"><a href="#"><img src="images/user-icon.png"></a></span>
            </ul>
            <span class="sign"><button><a href="#"> Sign Up ↗</a></button></span>
        </div>
        <hr>
    </section>
    <section class="main">
        <div class="img">
            <img src="images/tangier.png" alt="image of craftsman">
            <h1>Find the best <span>Hrayfi</span> <br>in Tangier , Easily !</h1><br>
            <p>Trusted professionals for all your projects at home, at the office, <br>or on the job site.</p>
        </div>
        <div class="btn">
            <button><a href="#">Search 🔍︎</a></button>
        </div>
        <?php foreach ($categories as $cat) : ?>
            <?php if ($cat['class'] == 'cat') : ?>
                <div class="cat">
                    <img src="<?= $cat['image'] ?>" alt="<?= $cat['alt'] ?>">
                    <h4><?= $cat['titre'] ?></h4>
                </div>
            <?php else : ?>
                <span class="<?= $cat['class'] ?>">
                    <img src="<?= $cat['image'] ?>" alt="<?= $cat['alt'] ?>">
                    <h4><?= $cat['titre'] ?></h4>
                </span>
            <?php endif; ?>
        <?php endforeach; ?>
    </section>
    <section class="footer">
        <img src="images/hrayfi-logo.png">
        <p>© Abdellah 2026. All right reserved.</p>
        <span class="icons">
            <?php foreach ($socials as $social) : ?>
                <a href="#"><img src="<?= $social['image'] ?>" alt="<?= $social['alt'] ?>"></a>
            <?php endforeach; ?>
        </span>
    </section>
</body>
</html>
