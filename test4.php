<?php 
    mysqli_report(MYSQLI_REPORT_OFF);

    $con = mysqli_connect("localhost", "root", "", "test");
    if( mysqli_connect_error() ){
        echo "Db Connect Error: ". mysqli_connect_error();
        exit;
    }
    if($_POST['submit']=='add'){
            $query = "insert into emp set 
            e_id = '". mysqli_escape_string($con, $_POST['id']) . "',
            e_name = '". mysqli_escape_string($con, $_POST['name']) . "',
            e_sal = '". mysqli_escape_string($con, $_POST['sal']) . "',
            e_comm = '". mysqli_escape_string($con, $_POST['comm']) . "',
            e_job = '". mysqli_escape_string($con, $_POST['job']) . "'";
            // $query="select * from emp where e_id='101'";
            $res = mysqli_query($con, $query );
            exit;
    }
    
    
    if( mysqli_error($con) ){
            echo $query . "<BR>";
            echo "Query Error: " . mysqli_error($con);exit;
    }
?>
<html>
    <body>
        <form method="post" >
            Emp id: <input type="number" name="id"><br>
            Emp name: <input type="text" name="name"><br>
            Emp sal: <input type="number" name="sal"><br>
            Emp commission: <input type="number" name="comm"><br>
            Emp job: <input type="text" name="job"><br>
            <!-- <button type="submit" value="add">add</button><br> -->
            <input type="submit" name="submit" id="" value="add">
            <!-- <input type="hidden" name="action" value="add"> -->
        </form>
    </body>
</html>