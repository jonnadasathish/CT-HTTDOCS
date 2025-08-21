<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
        Name:<input type="text" name="name" id=""><br>
        email: <input type="email" name="email" id=""><br>
        mobile number: <input type="number" name="number" id=""><br>
        <input type="submit">
    </form>
    <?php 
        echo "name is ".$_POST["name"] ."<br>";
        echo "mail is ".$_POST["email"] ."<br>";
        echo "mobile number is ".$_POST["number"] ."<br>";
    ?>
</body>
</html>