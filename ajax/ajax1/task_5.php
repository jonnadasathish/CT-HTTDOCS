<?php

$data_con = mysqli_connect("localhost","root","","lakshmi");
if(mysqli_connect_error() ){
	echo "<p>Error with Database :".mysqli_connect_error()."</p>";
	exit;
}

//echo "<pre>"; print_r($_POST);

if(isset($_POST['action']) && $_POST['action'] == "load_cities"){
	$city = [];
	$query = "select * from city order by state and city";
	$res = mysqli_query($data_con,$query);
	while ( $a = mysqli_fetch_assoc($res) ) {
		$city[] = $a;
	}
	echo json_encode($city);
	exit;
}

if( isset($_POST['action']) && $_POST['action'] == "add_city"){
	$query = "insert into city set state = '".mysqli_escape_string($data_con, $_POST['state'])."',city = '".mysqli_escape_string($data_con, $_POST['city'])."' ";
	mysqli_query($data_con,$query);
	if(mysqli_error($data_con) ){
		echo "fail";
		exit;
	}else{
		echo "success";
		exit;
	}

}


if(isset($_POST['action']) &&  $_POST['action'] == "delete_city" ){
		$query = "delete from city where  id = " . $_POST['city_id'];
		$res = mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";exit;
		}
		echo "success";
		exit;
	}

	if( isset($_POST['action']) && $_POST['action'] == "edit_city" ){
		$query = "update city set 
		state = '" . mysqli_escape_string($data_con, $_POST['state'] ) . "',city = '".mysqli_escape_string($data_con,$_POST['city'])."' ";
		mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";
			exit;
		}
		echo "success";
		exit;
	}

?>
<html>
<head>
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>

<div id="add_city_div" style="position: absolute; display: none;">
	<div class="modal" tabindex="-1" style="display: block;">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Add City</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hide_add_city_form()"></button>
				</div>

				<div class="modal-body">
					<table width="100%">
						<tbody>
							<tr>
								<td>State</td>
								<td><input type="text" class="form-control" id="new_state_city"></td>
							</tr>
							<tr>
								<td>City</td>
								<td><input type="text" class="form-control" id="new_city"></td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="modal-footer">
					 <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="hide_add_city_form()">Close</button>
	        <input type="button" class="btn btn-primary btn-sm" value="ADD" onclick="add_city()">
				</div>
			</div>
		</div>
	 </div>
</div>

<div id="edit_city_div" style="position: absolute; display: none;">
	<div class="modal" tabindex="-1" style="display: block;">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Edit City</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hide_edit_city_form()"></button>
				</div>

				<div class="modal-body">
					<table width="100%">
						<tbody>
							<tr>
								<td>State</td>
								<td><input type="text" class="form-control" id="edit_state_city"></td>
							</tr>
							<tr>
								<td>City</td>
								<td><input type="text" class="form-control" id="edit_city"></td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="modal-footer">
					 <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="hide_edit_city_form()">Close</button>
	        <input type="button" class="btn btn-primary btn-sm" value="Edit" onclick="edit_city()">
				</div>
			</div>
		</div>
	 </div>
</div>

<div class="d-flex">
	<table class="table table-bordered table-sm w-auto">
		<tr>
			<td>Cities</td>
		</tr>
		<tr>
			<td>
				<div><input type="button" class="btn btn-info btn-sm" value="+" onclick="show_add_city_form()" ></div>
				<table class="table table-bordered table-striped table-sm" >
					<tr>
						<td>Id</td>
						<td>State</td>
						<td>City</td>
						<td>Edit</td>
						<td>Delete</td>
					</tr>
					<tbody id="cities_list_div" >
					</tbody>
				</table>
			</td>
		</tr>	
	</table>
</div>

<table>
	<tr>
		<td>
			<pre id="cities_list_tree"></pre>
		</td>
	</tr>
</table>

<script>

	function show_add_city_form(){
		document.getElementById("add_city_div").style.display = 'block';
	}

	function hide_add_city_form(){
		document.getElementById("add_city_div").style.display = 'none';
	}
	
	function add_city() {
		var state = document.getElementById('new_state_city').value;
		var city = document.getElementById('new_city').value;

		vpostdata = "action=add_city&state="+encodeURIComponent(state)+"&city="+encodeURIComponent(city);
		data_con = new XMLHttpRequest();
		data_con.open("POST","?",true);
		data_con.onload = function() {
			if(this.responseText = "success"){
				load_cities();
				hide_add_city_form();
			}else{
				alert("There was an error at server !");
			}
		}
		data_con.setRequestHeader("content-type","application/x-www-form-urlencoded");
		data_con.send(vpostdata);
	}

	var cities_list = [];
	function load_cities(){
		data_con = new XMLHttpRequest();
		data_con.open("POST","?",true);
		data_con.onload = function() {
			cities_list = JSON.parse(this.responseText);
			generate_city_list();
		}
		data_con.setRequestHeader("content-type","application/x-www-form-urlencoded");
		data_con.send("action=load_cities");
	}

	function generate_city_list() {
		var str = "";
		for(var i=0;i<cities_list.length;i++){
			str = str + `<tr>
			<td>`+cities_list[i]['id']+`</td>
			<td>`+cities_list[i]['state']+`</td>
			<td>`+cities_list[i]['city']+`</td>
			<td><input type="button" value="E" onclick="show_edit_city_form(`+i+`)" ></td>
			<td><input type="button" value="X" onclick="delete_city(`+i+`)" ></td>
			</tr>`;
		}
		document.getElementById("cities_list_div").innerHTML = str;
		document.getElementById("cities_list_tree").innerHTML = JSON.stringify(cities_list,null,4);
	}

var editing_city_id = 0;
	function hide_edit_city_form(){
		document.getElementById("edit_city_div").style.display = 'none';
	}
	function show_edit_city_form(sid){
		editing_city_id = sid;
		document.getElementById("edit_city_div").style.display = 'block';
		document.getElementById("edit_state_city").value = cities_list[ editing_city_id ]['state'];
		document.getElementById("edit_city").value = cities_list[ editing_city_id ]['city'];

	}
	function edit_city(){
		cities_list[editing_city_id]['state'] = document.getElementById("edit_state_city").value;
		cities_list[editing_city_id]['city'] = document.getElementById("edit_city").value;
		vpostdata = "action=edit_state&state_id=" +cities_list[editing_city_id]['id']+ "&state=" +cities_list[editing_city_id]['state']+ "&city=" +cities_list[editing_city_id]['city'];

		data_con = new XMLHttpRequest();
		data_con.open( "POST", "task_5.php", true );
		data_con.onload = function(){
			if( this.responseText == "success" ){
				hide_edit_city_form();
				generate_city_list();
			}else{
				alert("There was an error");		
			}
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send( vpostdata );
	}

	deleting_city_id = 0;
	function delete_city(vi){
		deleting_city_id = vi;
		data_con = new XMLHttpRequest();
		vpostdata = "action=delete_city&city_id=" + cities_list[vi]['id'] ;
		data_con.open( "POST", "task_5.php", true );
		data_con.onload = function(){
			if( this.responseText == "success" ){
				cities_list.splice( deleting_city_id,1 );
				generate_city_list();
			}else{
				alert("There was an error");		
			}
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send(vpostdata);	
	}
load_cities();
</script>

</body>
</html>