<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="myStyles.css?<?= time(); ?>">
    <title>Home Page</title>
</head>

<body>
    <?php
    include_once("commonCode.php");
    navigationBar("home", $lang);
    ?>
    <h1><?= $translations["HomePageWelcome"] ?></h1>
    <div class="content">

        <img src="images/football.jpg"
            alt="Football"
            class="page-image">

        <h2><?= $translations["DiscoverTitle"] ?></h2>

        <p>
            <?= $translations["HomeDescription1"] ?>
        </p>

        <p>
            <?= $translations["HomeDescription2"] ?>
        </p>

        <h2><?= $translations["PopularPlayers"] ?></h2>

        <p>
            <?= $translations["PopularPlayersDescription"] ?>
        </p>

    </div>
</body>

</html>