<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $nameerr = $emailerr = $gendererr = $websiteerr = "";
        $name = $email = $gender = $comment = $website = "";
 
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
            if (empty($_POST["name"])) {
                $nameerr = "Name is required";
            } else {
                $name = $_POST["name"];
            }
 
            if(empty($_POST["email"])){
                $emailerr="email is required";
            } else{
                $email=$_POST["email"];
            }
 
            if(empty($_POST["website"])){
                $websiteerr="website name is required";
            } else{
                $website=$_POST["website"];
            }
 
            if(empty($_POST["gender"])){
                $gendererr="gender is required";
            } else{
                $gender=$_POST["gender"];
            }
        }
    ?> 
    <form action="./test3.php" method="post">
 
        Name: <input type="text" name="name">
       
        <span class="error">*<?php echo $nameerr ?></span>
        <br><br>
        Email:<input type="email" name="email">
       
        <span class="error">*<?php echo $emailerr ?></span>
        <br><br>
        Website:<input type="text" name="website">
           
        <span class="error">*<?php echo $websiteerr ?></span>
        <br><br>
        Gender:
        <input type="radio" name="gender" value="female">Female
        <input type="radio" name="gender" value="male">Male
        <input type="radio" name="gender" value="other">Other
        <span class="error">*<?php echo $gendererr ?></span>
        <br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
    <?php
        echo "<h2>Your input is </h2>";
        echo "$name <br>";
        echo "$email <br>";
        echo "$website<br>";
        echo "$gender<br>";
    ?>  
</body>
</html>