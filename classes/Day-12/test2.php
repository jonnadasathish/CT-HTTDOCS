<!-- save as validate_form.php -->
<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Validation</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<body>

<?php
$name = $email = $password = "";
$nameErr = $emailErr = $passwordErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Name Validation
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = test_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $nameErr = "Only letters and spaces allowed";
        }
    }

    // Email Validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    // Password Validation
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = test_input($_POST["password"]);
        if (strlen($password) < 6) {
            $passwordErr = "Password must be at least 6 characters";
        }
    }
}

function test_input($data) {
    $data = trim($data);              // remove space
    $data = stripslashes($data);      // remove slashes
    $data = htmlspecialchars($data);  // prevent XSS
    return $data;
}
?>
<div class="container">
    <h2>register</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Name: <input type="text" name="name" value="<?php echo $name; ?>" class="form-control">
        <span style="color:red"><?php echo $nameErr; ?></span><br><br>

        Email: <input type="text" name="email" value="<?php echo $email; ?>" class="form-control">
        <span style="color:red"><?php echo $emailErr; ?></span><br><br>

        Password: <input type="password" name="password" class="form-control">
        <span style="color:red"><?php echo $passwordErr; ?></span><br><br>

        <input type="submit" value="Register">
    </form>

    <?php
    // If all fields are valid, show user input
    if ($name && $email && $password && !$nameErr && !$emailErr && !$passwordErr) {
        echo "<h3>Submitted Data:</h3>";
        echo "<tr>". "</td> Name: $name </td> <td> Email: $email </td> <td> password: $password </td>"."</tr>";
    }
    ?>
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
