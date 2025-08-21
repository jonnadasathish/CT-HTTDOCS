<?php

// error_reporting( E_ALL & ~E_NOTICE );

	$con = mysqli_connect("localhost", "root", "", "test");
	if( mysqli_connect_error() ){
		echo "Db Connect Error: ". mysqli_connect_error();
		exit;
	}


if (isset($_POST['name'])) {
	$query = "insert into names set name = '".$_POST['name']."',designation = '".$_POST['dsg']."' ";

	$res = mysqli_query($con,$query);

	/*json_response([
		"status" => "success"
	]);*/

	exit;
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>ajax example</title>
</head>
<body>

	<div>
		Name : <input type="text" name="name"><br>
		Designation : <input type="text" name="dsg"><br>		
		<input type="button" value="save" onclick="save_name()">
	</div>
<script>
	function save_name(){
		var name = document.getElementById('name').value;
		var dsg = document.getElementById('dsg').value;
		var test = new XMLHttpRequest();
		data = "action=save_name&name="+encodeURIComponent(name)+ "&dsg="+encodeURIComponent(dsg);
		test.open("POST","task_1.php",true);
		test.onload = function(){
			if(this.responseText = "success"){
				alert("successfully saved !");
			}else {
				alert("error in server!");
			}
		}
		test.setRequestHeader("content-type","application/x-www-form-urlencoded");
		test.send(data);
	}

	
</script>


</body>
</html>