<?php 
    mysqli_report(MYSQLI_REPORT_OFF);

    $con = mysqli_connect("localhost", "root", "", "test");
    if( mysqli_connect_error() ){
        echo "Db Connect Error: ". mysqli_connect_error();
        exit;
    }
    else{
        echo "db connected";
    }
?>