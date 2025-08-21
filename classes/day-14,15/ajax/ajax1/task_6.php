<?php

$data_con = mysqli_connect("localhost","root","","lakshmi");
if(mysqli_connect_error() ){
	echo "<p>Error with Database :".mysqli_connect_error()."</p>";
	exit;
}

if(isset($_POST['action']) && $_POST['action'] == "load_areas"){
	$area = [];
	$query = "select * from area order by state and city and area";
	$res = mysqli_query($data_con,$query);
	while ( $a = mysqli_fetch_assoc($res) ) {
		$area[] = $a;
	}
	echo json_encode($area);
	exit;
}

if( isset($_POST['action']) && $_POST['action'] == "add_area"){
	$query = "insert into area set state = '".mysqli_escape_string($data_con, $_POST['state'])."',city = '".mysqli_escape_string($data_con, $_POST['city'])."',area = '".mysqli_escape_string($data_con,$_POST['area'])."' ";
	mysqli_query($data_con,$query);
	if(mysqli_error($data_con) ){
		echo "fail";
		exit;
	}else{
		echo "success";
		exit;
	}

}


if(isset($_POST['action']) &&  $_POST['action'] == "delete_area" ){
		$query = "delete from area where  id = " . $_POST['area_id'];
		$res = mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";exit;
		}
		echo "success";
		exit;
	}

	if( isset($_POST['action']) && $_POST['action'] == "edit_area" ){
		$query = "update area set 
		state = '" . mysqli_escape_string($data_con, $_POST['state'] ) . "',city = '".mysqli_escape_string($data_con,$_POST['city'])."',area = '".mysqli_escape_string($data_con,$_POST['area'] )."' ";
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

<div id="add_area_div" style="position: absolute; display: none;">
	<div class="modal" tabindex="-1" style="display: block;">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Add Area</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hide_add_area_form()"></button>
				</div>

				<div class="modal-body">
					<table width="100%">
						<tbody>
							<tr>
								<td>State</td>
								<td><input type="text" class="form-control" id="new_area_state"></td>
							</tr>
							<tr>
								<td>City</td>
								<td><input type="text" class="form-control" id="new_area_city"></td>
							</tr>
							<tr>
								<td>Area</td>
								<td><input type="text" class="form-control" id="new_area"></td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="modal-footer">
					 <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="hide_add_area_form()">Close</button>
	        <input type="button" class="btn btn-primary btn-sm" value="ADD" onclick="add_area()">
				</div>
			</div>
		</div>
	 </div>
</div>

<div id="edit_area_div" style="position: absolute; display: none;">
	<div class="modal" tabindex="-1" style="display: block;">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Edit Area</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hide_edit_area_form()"></button>
				</div>

				<div class="modal-body">
					<table width="100%">
						<tbody>
							<tr>
								<td>State</td>
								<td><input type="text" class="form-control" id="edit_area_state"></td>
							</tr>
							<tr>
								<td>City</td>
								<td><input type="text" class="form-control" id="edit_area_city"></td>
							</tr>
							<tr>
								<td>Area</td>
								<td><input type="text" class="form-control" id="edit_area"></td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="modal-footer">
					 <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="hide_edit_area_form()">Close</button>
	        <input type="button" class="btn btn-primary btn-sm" value="Edit" onclick="edit_area()">
				</div>
			</div>
		</div>
	 </div>
</div>

<div class="d-flex">
	<table class="table table-bordered table-sm w-auto">
		<tr>
			<td>Areas</td>
		</tr>
		<tr>
			<td>
				<div><input type="button" class="btn btn-info btn-sm" value="+" onclick="show_add_area_form()" ></div>
				<table class="table table-bordered table-striped table-sm" >
					<tr>
						<td>Id</td>
						<td>State</td>
						<td>City</td>
						<td>Area</td>
						<td>Edit</td>
						<td>Delete</td>
					</tr>
					<tbody id="areas_list_div" >
					</tbody>
				</table>
			</td>
		</tr>	
	</table>
</div>

<table>
	<tr>
		<td>
			<pre id="areas_list_tree"></pre>
		</td>
	</tr>
</table>

<script>

	function show_add_area_form(){
		document.getElementById("add_area_div").style.display = 'block';
	}

	function hide_add_area_form(){
		document.getElementById("add_area_div").style.display = 'none';
	}
	
	function add_area() {
		var state = document.getElementById('new_area_state').value;
		var city = document.getElementById('new_area_city').value;
		var area = document.getElementById("new_area").value;

		vpostdata = "action=add_area&state="+encodeURIComponent(state)+"&city="+encodeURIComponent(city)+"&area="+encodeURIComponent(area);
		data_con = new XMLHttpRequest();
		data_con.open("POST","?",true);
		data_con.onload = function() {
			if(this.responseText = "success"){
				load_areas();
				hide_add_area_form();
			}else{
				alert("There was an error at server !");
			}
		}
		data_con.setRequestHeader("content-type","application/x-www-form-urlencoded");
		data_con.send(vpostdata);
	}

	var areas_list = [];
	function load_areas(){
		data_con = new XMLHttpRequest();
		data_con.open("POST","?",true);
		data_con.onload = function() {
			areas_list = JSON.parse(this.responseText);
			generate_area_list();
		}
		data_con.setRequestHeader("content-type","application/x-www-form-urlencoded");
		data_con.send("action=load_areas");
	}

	function generate_area_list() {
		var str = "";
		for(var i=0;i<areas_list.length;i++){
			str = str + `<tr>
			<td>`+areas_list[i]['id']+`</td>
			<td>`+areas_list[i]['state']+`</td>
			<td>`+areas_list[i]['city']+`</td>
			<td>`+areas_list[i]['area']+`</td>
			<td><input type="button" value="E" onclick="show_edit_area_form(`+i+`)" ></td>
			<td><input type="button" value="X" onclick="delete_area(`+i+`)" ></td>
			</tr>`;
		}
		document.getElementById("areas_list_div").innerHTML = str;
		document.getElementById("areas_list_tree").innerHTML = JSON.stringify(areas_list,null,4);
	}

var editing_area_id = 0;
	function hide_edit_area_form(){
		document.getElementById("edit_area_div").style.display = 'none';
	}
	function show_edit_area_form(sid){
		editing_area_id = sid;
		document.getElementById("edit_area_div").style.display = 'block';
		document.getElementById("edit_area_state").value = areas_list[ editing_area_id ]['state'];
		document.getElementById("edit_area_city").value = areas_list[ editing_area_id ]['city'];
		document.getElementById("edit_area").value = areas_list[ editing_area_id ]['area'];

	}
	function edit_area(){
		areas_list[editing_area_id]['state'] = document.getElementById("edit_area_state").value;
		areas_list[editing_area_id]['city'] = document.getElementById("edit_area_city").value;
		areas_list[editing_area_id]['area'] = document.getElementById("edit_area").value;
		vpostdata = "action=edit_area&area_id=" +areas_list[editing_area_id]['id']+ "&state=" +areas_list[editing_area_id]['state']+ "&city=" +areas_list[editing_area_id]['city']+ "&area="+areas_list[editing_area_id]['area'];

		data_con = new XMLHttpRequest();
		data_con.open( "POST", "task_6.php", true );
		data_con.onload = function(){
			if( this.responseText == "success" ){
				hide_edit_area_form();
				generate_area_list();
			}else{
				alert("There was an error");		
			}
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send( vpostdata );
	}

	deleting_area_id = 0;
	function delete_area(vi){
		deleting_area_id = vi;
		data_con = new XMLHttpRequest();
		vpostdata = "action=delete_area&area_id=" + areas_list[vi]['id'] ;
		data_con.open( "POST", "task_6.php", true );
		data_con.onload = function(){
			if( this.responseText == "success" ){
				areas_list.splice( deleting_area_id,1 );
				generate_area_list();
			}else{
				alert("There was an error");		
			}
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send(vpostdata);	
	}
load_areas();
</script>

</body>
</html>