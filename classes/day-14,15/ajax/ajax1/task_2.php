<?php 

error_reporting( E_ALL & ~E_NOTICE );


$con = mysqli_connect("localhost","root","","lakshmi");
	if( mysqli_connect_error() ){
		echo mysqli_connect_error();
		exit;
	}

if ($_POST['action'] == "save_name") {
	$query = "insert into names set  name = '".$_POST['name']."',designation = '".$_POST['dsg']."', city = '".$_POST['city']."' ";

	$res = mysqli_query($con,$query);

	/*json_response([
		"status" => "success"
	]);*/

	exit;
}

if($_POST['action'] == "load_data" ){

		$names = [];
		$query = "select * from names order by name and designation and city";
		$res = mysqli_query($con, $query);
		while( $a = mysqli_fetch_assoc($res)  ){
			$names[] = $a;
		}
		//echo "<pre>"; print_r($names);
		echo json_encode($names);
		exit;
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
	<!-- <input type="button" value="+" onclick="add_data()"> -->
	<table border="1" cellspacing="0" cellpadding="5">
		<tr>
			<td>Name :</td>
			<td><input type="text" id="name"></td>
		</tr>
		<tr>
			<td>Designation :</td>
			<td><input type="text" id="dsg"></td>
		</tr>
		<tr>
			<td>City :</td>
			<td><input type="text" id="city"></td>
		</tr>
		
	</table>
	<input type="button" value="save" onclick="save_name()">

	
	<script>
		function save_name() {
			var name = document.getElementById('name').value;
			var dsg = document.getElementById('dsg').value;
			var city = document.getElementById('city').value;
			var test = new XMLHttpRequest();
			data = "action=save_name&name=" +encodeURIComponent(name)+ "&dsg=" +encodeURIComponent(dsg)+ "&city=" +encodeURIComponent(city);
			test.open("POST", "task_2.php",true);
			test.onload = function(){
				if(this.responseText = "success"){
					load_data();
					generate_data_list();
					alert("successfully saved !");
				}else{
					alert("error in database!");
				}
			}
			test.setRequestHeader("content-type","application/x-www-form-urlencoded");
			test.send(data);
		}

		var data_list = [];
		function load_data() {
			con = new XMLHttpRequest();
			con.open("POST","task_2.php",true);
			con.onload = function(){
				data_list = JSON.parse(this.responseText);
				console.log(data_list);
				generate_data_list();
			}
			con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
			con.send( "action=load_data" );
		}

		function generate_data_list(){
			var str = "";
			for(var i=0;i<data_list.length;i++){
				str = str + `<tr>
				<td>`+data_list[i]['id']+`</td>
				<td>`+data_list[i]['name']+`</td>
				<td>`+data_list[i]['designation']+`</td>
				<td>`+data_list[i]['city']+`</td>
				</tr>`
			}
			document.getElementById("data_list_div").innerHTML = str;
			document.getElementById("data_list_tree").innerHTML = JSON.stringify(data_list,null,4);
		}

	</script>

	<table border="1">
		<tr>
			<th>id</th>
			<th>Name</th>
			<th>Designation</th>
			<th>City</th>
		</tr>
		<tbody id="data_list_div"></tbody>
	</table>

<pre id="data_list_tree"></pre>

</body>
</html>