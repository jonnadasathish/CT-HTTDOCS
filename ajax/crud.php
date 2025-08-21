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
        }else{
 
 
            $cond = '';
            $_POST['keyword'] = 'divya';
            if(isset($_POST['keyword']) && $_POST['keyword'] !='' ){
                $keyword = $_POST['keyword'];
 
                $cond = "where  name like '%$keyword%' ";
 
            }
 
 
            $page = (isset($_GET['page']))? $_GET['page']:0;
            $perpage = 5;
            $start = 0;
 
            $query = "select count(id) as cnt from users $cond";
            $result = mysqli_query($con,$query);
            $row = mysqli_fetch_assoc($result);
            $totalrow = $row['cnt'];
            echo($totalrow);
 
            $pages = ceil($totalrow / $perpage);
            echo $pages;
 
            $query = "SELECT * FROM users $cond limit $page, $perpage";
            $result = mysqli_query($con, $query);
 
 
        }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
</head>
<body>
 
    <div class="container mt-4">
        <div class="d-flex justify-content-between">
            <h2>Employee Details</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Add Employee
            </button>
        </div>
 
        <div class="alert alert-success d-flex align-items-center d-none" role="alert">
            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
            <div>
                An example success alert with an icon
            </div>
        </div>
        <div class="alert alert-danger d-flex align-items-center d-none" role="alert">
            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:"><use xlink:href="#exclamation-triangle-fill"/></svg>
            <div>
                An example danger alert with an icon
            </div>
        </div>
 
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="" method="POST" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- <input type="number" name="id" class="form-control mb-2" placeholder="User ID" required> -->
                        <input type="text" name="name" class="form-control mb-2" placeholder="User Name" required>
                        <input type="email" name="email" class="form-control mb-2" placeholder="User Email" required>
                        <input type="number" name="number" class="form-control mb-2" placeholder="User Mobile" required>
                        <input type="text" name="address" class="form-control mb-2" placeholder="User Address" required>
                        <input type="password" name="password" class="form-control mb-2" placeholder="User Password" required>
                        <input type="number" name="status" class="form-control mb-2" placeholder="User Status" required>
                        <input type="date" name="create_date" class="form-control mb-2" required>
                        <input type="date" name="modify_date" class="form-control mb-2" required>
                        <input type="hidden" name="action" value="add">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" id="save" class="btn btn-primary save">Save</button>
                    </div>
                </form>
            </div>
        </div>
 
        <div class="row">
            <div class="col-12">
                <form class="row g-3">
 
                <div class="col-auto">
                    <label for="inputPassword2" class="visually-hidden">Search</label>
                    <input type="text" class="form-control" id="inputPassword2" placeholder="Keyword" name="keyword" value="<?=(isset($_POST['keyword']))?$_POST['keyword']:'' ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary mb-3">Search</button>
                </div>
                </form>
            </div>
        </div>
        <!-- Employee Table -->
        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Password</th>
                    <th>Status</th>
                    <th>Created Date</th>
                    <th>Modified Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                   
                    while ($emp = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td>{$emp['id']}</td>
                            <td>{$emp['name']}</td>
                            <td>{$emp['email']}</td>
                            <td>{$emp['mobile']}</td>
                            <td>{$emp['address']}</td>
                            <td>{$emp['password']}</td>
                            <td>{$emp['status']}</td>
                            <td>{$emp['created_date']}</td>
                            <td>{$emp['modified_date']}</td>
                        </tr>";
                    }
                ?>
            </tbody>
        </table>
 
        <div class="row">
            <div class="col-12">
                <a href="crud.php?page=1">First</a>
                <?php
                    if($keyword){
                        $params = '&keyword='.$keyword;
                    }
                for($i=1; $i <= $pages; $i++){
 
                    echo "<a href=\"crud.php?page=$i$params\">$i</a>";
 
                }
 
                ?>
                <a href="crud.php?page=<?php echo $pages?>">Last</a>
            </div>
        </div>
    </div>
 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    $( "#save" ).on( "click", function( event ) {
            // alert('test');
            // var str = $( "form" ).serialize();
            //  alert(str);
             
        // $.post( "crud.php", $( "form" ).serialize() );
 
        $.ajax({
            method: "POST",
            url: "crud.php",
            data: $( "form" ).serialize()
        })
        .done(function( msg ) {
            alert( "Data Saved: " + msg );
            if(msg == 'success'){
              $('#exampleModal').modal('hide');
 
            }else{
 
            }
        });
 
        return false;
    });
 
 
 
 
 
    </script>
</body>
</html>