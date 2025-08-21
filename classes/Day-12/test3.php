<!-- save as validate_form.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Employee details</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<body>
    <?php
        // Each employee is an associative array
        $employees = [
            [
                "id" => 101,
                "name" => "Satish Jonnada",
                "email" => "satish@example.com",
                "department" => "Development",
                "designation" => "PHP Developer"
            ],
            [
                "id" => 102,
                "name" => "Anjali Sharma",
                "email" => "anjali@example.com",
                "department" => "Testing",
                "designation" => "QA Engineer"
            ],
            [
                "id" => 103,
                "name" => "Raj Verma",
                "email" => "raj@example.com",
                "department" => "HR",
                "designation" => "HR Manager"
            ]
        ];
        
        if(isset($_POST["id"] )){
            $id=$_POST["id"];
            $email=$_POST["email"];
            $name=$_POST["name"];
            $department=$_POST["department"];
            $designation=$_POST["designation"];
            $samp_arr=[
                "id" => $id,
                "email" => $email,
                "name" =>$name,
                "department" =>$department,
                "designation" => $designation
            ];
            $employees[]=$samp_arr;
        }
        
    ?>

<div class="container">
    <div class="d-flex justify-content-between">
        <div>
            <h2>Employee details</h2>
        </div>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Add Employee Details
            </button>
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Employee details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="./test3.php" method="post">
                        Emp id: <input type="number" name="id" id="" class="form-control">
                        Emp name: <input type="text" name="name" id="" class="form-control">
                        Emp email: <input type="email" name="email" id="" class="form-control">
                        Emp department: <input type="text" name="department" id="" class="form-control">
                        Emp designation: <input type="text" name="designation" id="" class="form-control">
                        <!-- <input type="submit" name="" id=""> -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
            </div>
        </div>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <td>Employee ID</td>
                <td>Name</td>
                <td>Email</td>
                <td>Department</td>
                <td>Designation</td>
            </tr>
        </thead>
        <tbody>
            <?php 
                foreach($employees as $emp){
                    
                    echo "<tr>";
                
                    echo "<td>".$emp['id']."</td>";
                    echo "<td>".$emp['name']."</td>";
                    echo "<td>".$emp['email']."</td>";
                    echo "<td>".$emp['department']."</td>";
                    echo "<td>".$emp['designation']."</td>";

                    echo "</tr>";
                }
            ?>
        </tbody>
    </table>
    
   

</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
