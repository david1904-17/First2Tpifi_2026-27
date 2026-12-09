<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="myStyles.css?<?= time(); ?>">
    <title>Contact Us</title>
</head>

<body>

    <?php
    include_once("commonCode.php");
    navigationBar("contact", $lang);
    ?>

    <h1><?= $translations["ContactPageAskName"] ?></h1>

    <div class="content">

        <form method="POST">

            <label>
                <?= $translations["ContactPageName"] ?>:
            </label>

            <input type="text" name="username">

            <br><br>

            <label>
                <?= $translations["ContactPageMessage"] ?>:
            </label>

            <textarea name="message" rows="5"></textarea>

            <br><br>

            <button type="submit">
                <?= $translations["ContactPageSendMessage"] ?>
            </button>

        </form>

    </div>

</body>

</html>