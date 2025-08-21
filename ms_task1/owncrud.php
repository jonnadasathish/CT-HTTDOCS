<?php
header('Content-Type: application/json');

$con=mysqli_connect("localhost","root","","training");
if(mysqli_connect_error()){
echo mysqli_connect_error();
exit();
}

 if(isset($_POST["action"]) ){
      $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["number"];
    $address = $_POST["address"];
    $password = $_POST["password"];
    $status = $_POST["status"];
    $create_date = $_POST["create_date"];
    $modify_date = $_POST["modify_date"];

    if( $_POST["action"]=="add"){

        $query = "INSERT INTO users (name, email, mobile, address, password, status, created_date, modifie_date)
                VALUES ('$name', '$email', '$mobile', '$address', '$password', '$status', '$create_date', '$modify_date')";
      $result = mysqli_query($con, $query);
      echo json_encode(["success" => $result]);
      exit;
    }
    else if($_POST["action"]=="edit"){
      $id=$_POST["id"];
      $query = "update users set name='$name',email='$email',mobile='$mobile',address='$address',password='$password',status='$status',created_date='$create_date',modifie_date='$modify_date' where id='$id'";
      $result=mysqli_query($con,$query);
      echo json_encode(["success" => $result]);

      exit;
    }
    else{
      $id=$_POST["id"];
      $query="delete from users where id='$id'";
      $res=mysqli_query($con,$query);
       if( mysqli_error($con) ){
            echo mysqli_error($con);exit;
        }
      echo json_encode(["success" => $res]);
      exit;
    }

 }
 if(isset($_GET["action"]) && $_GET["action"]=="list"){
   $query = "SELECT * FROM users";
    $result = mysqli_query($con, $query);
    $users = [];
    while ($emp = mysqli_fetch_assoc($result)) {
        $users[] = $emp;
    }

    echo json_encode(["users" => $users]);
    exit;

 }


 ?>