<?php require './includes/menu.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="get">
        <p>
            <label for="name">name:</label>
            <input type="text" name="name" id="name" type="text">
        </p>
        <p>
            <label for="email">email:</label>
            <input type="text" name="email" id="email" type="text">
        </p>
        <p>
            <label for="comments">comments:</label>
            <textarea name="comments" id="comments"></textarea>
        </p>
        <p>
            <input type="submit" value="send message" name="send">
        </p>
    </form>
</body>
</html>

