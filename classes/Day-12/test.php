<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <?php 
        $name=$email=$password="";
        $nameErr = $emailErr =$passwordErr = "";
        if(isset($name)){
            $name=$_POST["name"];
            $name=htmlspecialchars($name);
            $name=stripslashes($name);
            $name=trim($name);
            $exp="/^[a-zA-Z]+$/";
            if(!preg_match($exp,$name)){
                $nameErr = "Only letters and spaces allowed";
            }
        }
    ?>
    <div class="container">
        <form action="./test.php" method="post" >
            <label for="name" class="form-label">Enter name:</label>
            <input type="text" name="name" id=""  class="form-control">
            <span style="color:red"><?php echo $nameErr; ?></span><br>
            <label for="password" class="form-label">Enter password:</label>
            <input type="password" name="password" id=""  class="form-control">
            <label for="email" class="form-label">Enter password:</label>
            <input type="email" name="email" id=""  class="form-control">
            <br>
            <input type="submit" name="" id="" class="btn btn-primary">
        </form>
    </div>
    

    

    <?php 
        echo "<h4>Your data is: </h4>"."<br>";
        echo $name."<br>";
        echo $_POST["password"]."<br>";
        echo $_POST["email"];
    
    ?>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>