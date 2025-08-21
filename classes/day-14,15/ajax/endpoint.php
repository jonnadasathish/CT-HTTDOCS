<?php
        $con = mysqli_connect("localhost", "root", "", "training");
        if (mysqli_connect_error()) {
            echo "DB Connection Error: " . mysqli_connect_error();
            exit;
        }

        // Insert new employee if POST request received
        if (isset($_POST['action']) && $_POST['action'] =='add') {
            // $id = $_POST["id"];
            $name = $_POST["name"];
            $email = $_POST["email"];
            $mobile = $_POST["number"];
            $address = $_POST["address"];
            $password = $_POST["password"];
            $status = $_POST["status"];
            $create_date = $_POST["create_date"];
            $modify_date = $_POST["modify_date"];

            $query = "INSERT INTO users (name, email, mobile, address, password, status, created_date, modified_date)
                      VALUES ( '$name', '$email', '$mobile', '$address', '$password', '$status', '$create_date', '$modify_date')";
            mysqli_query($con, $query);

            $id="";
             $name = "";
            $email = "";
            $mobile = "";
            $address = "";
            $password = "";
            $status = "";
            $create_date = "";
            $modify_date = "";

            echo 'success';
            exit;

        }else if (isset($_POST['action']) && $_POST['action'] =='edit') {


            
        }else if (isset($_POST['action']) && $_POST['action'] =='delete') {
        }else if (isset($_POST['action']) && $_POST['action'] =='fetch') {

        }
?>