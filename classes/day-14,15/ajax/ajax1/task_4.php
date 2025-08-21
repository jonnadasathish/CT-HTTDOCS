<?php

	error_reporting( E_ALL & ~E_NOTICE );

	$data_con = mysqli_connect("localhost", "root", "", "lakshmi");
	if( mysqli_connect_error( ) ){
		echo mysqli_connect_error( );
		exit;
	}

	if( $_POST['action'] == "load_states"){
		
		$state = [];
		$query = "select * from state order by state";
		$res = mysqli_query($data_con, $query);
		while( $row = mysqli_fetch_assoc($res)  ){
			$state[] = $row;
		}
		echo json_encode($state);
		exit;
	}

	if( $_POST['action'] == "add_state" ){
		$query = "insert into state set 
		state = '" . mysqli_escape_string($data_con, $_POST['state'] ) . "'";
		mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";
			exit;
		}
		echo "success";
		exit;
	}

if( $_POST['action'] == "delete_state" ){
		$query = "delete from state where id = " . $_POST['state_id'];
		$res = mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";exit;
		}
		echo "success";
		exit;
	}

	if( $_POST['action'] == "edit_state" ){
		$query = "update state set 
		state = '" . mysqli_escape_string($data_con, $_POST['state'] ) . "'
		where id = " . $_POST['state_id'];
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

<div id="add_state_div" style="position: absolute;display: none;">
	<div class="modal" tabindex="-1" style="display: block;">
	   <div class="modal-dialog">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title">Add State</h5>
	        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hide_add_state_form()"></button>
	      </div>
	      <div class="modal-body">

	      <table width="100%">
					<tbody>
						<tr>
							<td>State</td>
							<td><input  class="form-control" type="text" id="new_state"></td>
						</tr>
					</tbody>
				</table>


	      </div>
	      <div class="modal-footer">
	        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="hide_add_state_form()">Close</button>
	        <input type="button" class="btn btn-primary btn-sm" value="ADD" onclick="add_state()">
	      </div>
	    </div>
	  </div>
	</div>
</div>

<div id="edit_state_div" style="position: absolute;display: none;">
	<div class="modal" tabindex="-1" style="display: block;">
	   <div class="modal-dialog">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title">Edit State</h5>
	        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hide_edit_state_form()"></button>
	      </div>
	      <div class="modal-body">

	       	<table width="100%">
			<tbody>
			<tr>
				<td>State</td>
				<td><input  class="form-control" type="text" id="edit_state"></td>
			</tr>
		</tbody></table>


	      </div>
	      <div class="modal-footer">
	        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="hide_edit_state_form()">Close</button>
	        <input type="button" class="btn btn-primary btn-sm" value="EDIT" onclick="edit_state()">
	      </div>
	    </div>
	  </div>
	</div>
</div>


<div class="d-flex">
	<table class="table table-bordered table-sm w-auto">
		<tr>
			<td>States</td>
		</tr>
		<tr>
			<td>
				<div><input type="button" class="btn btn-info btn-sm" value="+" onclick="show_add_state_form()" ></div>
				<table class="table table-bordered table-striped table-sm" >
					<tr>
						<td>Id</td>
						<td>State</td>
						<td>Edit</td>
						<td>Delete</td>
					</tr>
					<tbody id="states_list_div" >
					</tbody>
				</table>
			</td>
		</tr>	
	</table>
</div>

<table>
	<tr>
		<td>
			<pre id="states_list_tree"></pre>
		</td>
	</tr>
</table>


<script>
	function show_add_state_form(){
		document.getElementById("add_state_div").style.display = 'block';
	}
	function hide_add_state_form(){
		document.getElementById("add_state_div").style.display = 'none';
	}

	function add_state(){
		state = document.getElementById("new_state").value;
		vpostdata = "action=add_state&state="+encodeURIComponent(state);

		data_con = new XMLHttpRequest();
		data_con.open("POST","task_4.php",true);
		data_con.onload = function(){
			if(this.responseText = "success"){
				load_states();
				hide_add_state_form();
			}else{
				alert("There was an error at server");
			}
		}
		data_con.setRequestHeader("content-type","application/x-www-form-urlencoded");
		data_con.send(vpostdata);
	}

	var states_list = [];
	function load_states(){
		data_con = new XMLHttpRequest();
		data_con.open( "POST", "task_4.php", true );
		data_con.onload = function(){
			states_list = JSON.parse( this.responseText );
			generate_state_list();
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send("action=load_states");
	}
	function generate_state_list(){
		var str = "";
		
		for(var i=0;i<states_list.length;i++){
			
			str = str + `<tr>
				<td>`+ states_list[i]['id']+`</td>
				<td>`+ states_list[i]['state'] + `</td>
				<td><input type="button" value="E" onclick="show_edit_state_form(`+i+`)" ></td>
				<td><input type="button" value="X" onclick="delete_state(`+i+`)" ></td>
			</tr>`;
		}
		document.getElementById("states_list_div").innerHTML = str;
		document.getElementById("states_list_tree").innerHTML = JSON.stringify(states_list,null,4);
	}

	var editing_state_id = 0;
	function hide_edit_state_form(){
		document.getElementById("edit_state_div").style.display = 'none';
	}
	function show_edit_state_form(sid){
		editing_state_id = sid;
		document.getElementById("edit_state_div").style.display = 'block';
		document.getElementById("edit_state").value = states_list[ editing_state_id ]['state'];
	}
	function edit_state(){
		states_list[editing_state_id]['state'] = document.getElementById("edit_state").value;
		vpostdata = "action=edit_state&state_id=" +states_list[editing_state_id]['id']+ "&state=" +states_list[editing_state_id]['state'];

		data_con = new XMLHttpRequest();
		data_con.open( "POST", "task_4.php", true );
		data_con.onload = function(){
			if( this.responseText == "success" ){
				hide_edit_state_form();
				generate_state_list();
			}else{
				alert("There was an error");		
			}
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send( vpostdata );
	}
	deleting_state_id = 0;
	function delete_state(vi){
		deleting_state_id = vi;
		data_con = new XMLHttpRequest();
		vpostdata = "action=delete_state&state_id=" + states_list[vi]['id'] ;
		data_con.open( "POST", "task_4.php", true );
		data_con.onload = function(){
			if( this.responseText == "success" ){
				states_list.splice( deleting_state_id,1 );
				generate_state_list();
			}else{
				alert("There was an error");		
			}
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send(vpostdata);	
	}
	load_states();
</script>
</body>
</html>