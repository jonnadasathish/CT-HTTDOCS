<?php

mysqli_report(MYSQLI_REPORT_OFF);

$con = mysqli_connect("localhost", "root", "", "test");
if( mysqli_connect_error() ){
    echo "Db Connect Error: ". mysqli_connect_error();
    exit;
}

if( isset($_GET['action']) ){
    if( $_GET['action'] == "delete_record" ){

        if( !isset($_GET['id']) ){
            echo "Id missng";exit;
        }
        if( !is_numeric($_GET['id']) ){
            echo "Id Incorrect";exit;
        }

        $query = "select * from cities where id = " . $_GET['id'];
        $res = mysqli_query($con,$query);
        if( mysqli_error($con) ){
            echo mysqli_error($con);exit;
        }
        $row = mysqli_fetch_assoc($res);
        if(!$row ){
            echo "There is no record exists with id = '" . $_GET['id'] . "'";
            exit;
        }

        $query = "delete from cities where id = " . $_GET['id'];
        $res = mysqli_query($con,$query);

        header("Location: ?event=DeletedRecord");exit;
    }
}

if( isset($_POST['action']) ){

    if( $_POST['action'] == "insert" ){

        if( !isset($_POST['city']) ){
            echo "City is required";exit;
        }
        if( !isset($_POST['pincode']) ){
            echo "Pincode is required";exit;
        }
        if( !isset($_POST['mla']) ){
            echo "MLA is required";exit;
        }
        if( !preg_match("/^[a-z\ ]+$/i", $_POST['city']) ){
            echo "City is incorrect";exit;
        }
        if( !preg_match("/^[0-9]{6}$/i", $_POST['pincode']) ){
            echo "Pincode is incorrect";exit;
        }
        if( !preg_match("/^[a-z\ ]+$/i", $_POST['mla']) ){
            echo "MLA is incorrect";exit;
        }

        $query = "insert into cities set 
        city = '". mysqli_escape_string($con, $_POST['city']) . "',
        pincode = '". mysqli_escape_string($con, $_POST['pincode']) . "',
        mla = '". mysqli_escape_string($con, $_POST['mla']) . "'";

        //echo $query . "\n"; 

        $res = mysqli_query($con, $query );
        if( mysqli_error($con) ){
            echo $query . "<BR>";
            echo "Query Error: " . mysqli_error($con);exit;
        }

        //echo "Data inserted successfully";
        header("Location: ?event=DataInserted");
        exit;
    }
    if( $_POST['action'] == "update" ){

        if( !isset($_POST['city']) ){
            echo "City is required";exit;
        }
        if( !isset($_POST['pincode']) ){
            echo "Pincode is required";exit;
        }
        if( !isset($_POST['mla']) ){
            echo "MLA is required";exit;
        }
        if( !preg_match("/^[a-z\ ]+$/i", $_POST['city']) ){
            echo "City is incorrect";exit;
        }
        if( !preg_match("/^[0-9]{6}$/i", $_POST['pincode']) ){
            echo "Pincode is incorrect";exit;
        }
        if( !preg_match("/^[a-z\ ]+$/i", $_POST['mla']) ){
            echo "MLA is incorrect";exit;
        }

        $query = "update cities set 
        city = '". mysqli_escape_string($con, $_POST['city']) . "',
        pincode = '". mysqli_escape_string($con, $_POST['pincode']) . "',
        mla = '". mysqli_escape_string($con, $_POST['mla']) . "' 
        where id = '" . $_POST['id'] . "' ";

        //echo $query . "\n"; 

        $res = mysqli_query($con, $query );
        if( mysqli_error($con) ){
            echo $query . "<BR>";
            echo "Query Error: " . mysqli_error($con);exit;
        }

        //echo "Data inserted successfully";
        header("Location: ?event=DataInserted");
        exit;
    }
}

?>
<html>
<body>
<style>
    table{ border-collapse: collapse; }
    table td{ border:1px solid #ccc; padding:5px; }
    table tr:first-Child{ background-color:#eee; font-weight:bold; }
</style>

<?php 
if( isset($_GET['go']) &&   $_GET['go'] == "edit" ){ ?>

    <?php 

        if( !isset($_GET['id']) ){
            echo "Id missng";exit;
        }
        if( !is_numeric($_GET['id']) ){
            echo "Id Incorrect";exit;
        }

        $query = "select * from cities where id = " . $_GET['id'];
        $res = mysqli_query($con,$query);
        if( mysqli_error($con) ){
            echo mysqli_error($con);exit;
        }
        $row = mysqli_fetch_assoc($res);
        if(!$row ){
            echo "There is no record exists with id = '" . $_GET['id'] . "'";
            exit;
        }
    ?>

    <div>You are editing record: <?=$_GET['id'] ?></div>
    <form method="post" >
        <div>City: <input type="text" name="city" value="<?=$row['city'] ?>" ></div>
        <div>Pincode: <input type="text" name="pincode" value="<?=$row['pincode'] ?>" ></div>
        <div>MLA: <input type="text" name="mla" value="<?=$row['mla'] ?>" ></div>
        <div><input type="submit" name="btn" value="Update" ></div>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?=$_GET['id'] ?>">
    </form>

<?php }else if( isset($_GET['go']) &&  $_GET['go'] == "add" ){ ?>

    <form method="post" >
        <div>City: <input type="text" name="city" ></div>
        <div>Pincode: <input type="text" name="pincode" ></div>
        <div>MLA: <input type="text" name="mla" ></div>
        <div><input type="submit" name="btn" value="Add Record" ></div>
        <input type="hidden" name="action" value="insert">
    </form>

<?php }else{ ?>

    <?php 
    $res = mysqli_query($con, "select * from cities order by city");
    ?>
    <div><a href="?go=add" >Add Record</a></div>
    <table>
        <tr>
            <td>City</td>
            <td>Pincode</td>
            <td>MLA</td>
        </tr>
        <?php while( $row = mysqli_fetch_assoc($res) ){ ?>
        <tr>
            <td><?=$row['city'] ?></td>
            <td><?=$row['pincode'] ?></td>
            <td><?=$row['mla'] ?></td>
            <!-- <td><a href="?go=edit&id=<?=$row['id'] ?>" >E</a></td> -->
            <!-- <td><input type="button" value="X" onclick="delete_record(<?=$row['id'] ?>)" ></td> -->
            <!-- <td><a href="?action=delete_record&id=<?=$row['id'] ?>" >X</a></td> -->
        </tr>
        <?php } ?>
    </table>
    <!-- <script>
        function delete_record( id ){
            if( confirm("Are you sure to delete city?") ){
                document.location = "?action=delete_record&id="+id;
            }
        }
    </script> -->

<?php } ?>

</body>
</html>
