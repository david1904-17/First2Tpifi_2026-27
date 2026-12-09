<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="myStyles.css?<?= time(); ?>">
    <title>About Us</title>
</head>

<body>

    <?php
    include_once("commonCode.php");
    navigationBar("about", $lang);
    ?>

    <div class="content">

        <h1><?= $translations["AboutPageMainText"] ?></h1>

        <img src="images/about-football.jpg"
            alt="Football"
            class="page-image">

        <h2><?= $translations["AboutSubtitle"] ?></h2>

        <p><?= $translations["AboutText1"] ?></p>

        <p><?= $translations["AboutText2"] ?></p>

        <h2><?= $translations["AboutGoal"] ?></h2>

        <p><?= $translations["AboutText3"] ?></p>

    </div>

</body>

</html>