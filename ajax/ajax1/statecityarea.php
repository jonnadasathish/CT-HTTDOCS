<?php

	error_reporting( E_ALL & ~E_NOTICE );

	$data_con = mysqli_connect("localhost", "root", "", "lakshmi");
	if( mysqli_connect_error( ) ){
		echo mysqli_connect_error( );exit;
	}

	########### state code #############


	if( $_POST['action'] == "load_states"){
		
		$states = [];
		$query = "select * from states order by state";
		$res = mysqli_query($data_con, $query );
		while( $row = mysqli_fetch_assoc( $res)  ){
			$states[] = $row;
		}
		echo json_encode($states);
		exit;
	}

	if( $_POST['action'] == "add_state" ){
		$query = "insert into states set 
		state = '" . mysqli_escape_string($data_con, $_POST['state'] ) . "' 	";
		mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";
			exit;
		}
		echo "success";
		exit;
	}

	if( $_POST['action'] == "edit_state" ){
		$query = "update states set 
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

	if( $_POST['action'] == "delete_state" ){
		$query = "delete from states where id = '".$_POST['state_id']."' ";
		$res = mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";exit;
		}
		$query2 = "delete from cities where state_id = '".$_POST['state_id']."' ";
		$res2 = mysqli_query($data_con, $query2);

		echo "success";
		exit;
	}

		########### City code #############

	if( $_POST['action'] == "load_cities"){
		$cities = [];
		$query = "select * from cities where state_id= '".$_POST['state_id']."' ";
		$res = mysqli_query($data_con,$query);
		while($a = mysqli_fetch_assoc($res) ){
			$cities[] = $a;
		}
		echo json_encode($cities);
		exit;
	}

	if( $_POST['action'] == "add_city"){
		$query = "insert into cities set state_id = '".$_POST['state_id']."',city = '".$_POST['city']."' ";
		mysqli_query($data_con, $query);
		if(mysqli_error($data_con) ){
			echo "fail";
			exit;
		}else{
			echo "success";
			exit;
		}
	}

	if($_POST['action'] == "edit_city"){
		$query = "update cities set 
		city = '" . mysqli_escape_string($data_con, $_POST['city'] ) . "'
		where id = " . $_POST['state_id'];
		mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";
			exit;
		}
		echo "success";
		exit;
	}

	if( $_POST['action'] == "delete_city" ){
		$query = "delete from cities where id = '".$_POST['state_id']."' ";
		$res = mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";exit;
		}
		echo "success";
		exit;
	}

		########### Area code #############

	if( $_POST['action'] == "load_areas"){
		$areas = [];
		$query = "select * from areas where city_id= '".$_POST['city_id']."' ";
		$res = mysqli_query($data_con,$query);
		while($a = mysqli_fetch_assoc($res) ){
			$areas[] = $a;
		}
		echo json_encode($areas);
		exit;
	}

	if($_POST['action'] == "add_area"){
		$query = "insert into areas set city_id = '".$_POST['city_id']."',area = '".$_POST['area']."' ";
		mysqli_query($data_con, $query);
		if(mysqli_error($data_con) ){
			echo "fail";
			exit;
		}else{
			echo "success";
			exit;
		}
	}

	if($_POST['action'] == "edit_area"){
		$query = "update areas set 
		area = '" . mysqli_escape_string($data_con, $_POST['area'] ) . "'
		where id = " . $_POST['city_id'];
		mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";
			exit;
		}
		echo "success";
		exit;
	}

	if( $_POST['action'] == "delete_area" ){
		$query = "delete from areas where id = " . $_POST['city_id'];
		$res = mysqli_query($data_con, $query);
		if( mysqli_error($data_con) ){
			echo "fail";exit;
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

		########### state code #############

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
		</tbody></table>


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

		########### City code #############

<div id="add_city_div" style="position: absolute;display: none;">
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
				<td><select id="new_city_state" class="form-select" >
				</select></td>
			</tr>
			<tr>
				<td>City</td>
				<td><input  class="form-control" type="text" id="new_city"></td>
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

<div id="edit_city_div" style="position: absolute;display: none;">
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
				<td>City</td>
				<td><input  class="form-control" type="text" id="edit_city"></td>
			</tr>
		</tbody></table>


	      </div>
	      <div class="modal-footer">
	        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="hide_edit_city_form()">Close</button>
	        <input type="button" class="btn btn-primary btn-sm" value="EDIT" onclick="edit_city()">
	      </div>
	    </div>
	  </div>
	</div>
</div>

	########### Area code #############

<div id="add_area_div" style="position: absolute;display: none;">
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
				<td>City</td>
				<td><select  class="form-select"  id="new_area_city">
				</select></td>
			</tr>
			<tr>
				<td>Area</td>
				<td><input  class="form-control"  id="new_area"></td>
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

<div id="edit_area_div" style="position: absolute;display: none;">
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
				<td>Area</td>
				<td><input  class="form-control" type="text" id="edit_area"></td>
			</tr>
		</tbody></table>


	      </div>
	      <div class="modal-footer">
	        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="hide_edit_area_form()">Close</button>
	        <input type="button" class="btn btn-primary btn-sm" value="EDIT" onclick="edit_area()">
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
						<td>State</td>
						<td>Edit/delete</td>
					</tr>
					<tbody id="states_list_div" >
					</tbody>
				</table>
			</td>
		</tr>	
	</table>
	<table class="table table-bordered table-sm w-auto">
		<tr>
			<td>Cities</td>
		</tr>
		<tr>
			<td>
				<div><input type="button" class="btn btn-info btn-sm" value="+" onclick="show_add_city_form()" ></div>
				<table class="table table-bordered table-striped table-sm" >
					<tr>
						<td>City</td>
						<td>Edit/delete</td>
					</tr>
					<tbody id="cities_list_div">
					</tbody>
				</table>
			</td>
		</tr>	
	</table>
	<table class="table table-bordered table-sm w-auto">
		<tr>
			<td>Areas</td>
		</tr>
		<tr>
			<td>
				<div><input type="button" class="btn btn-info btn-sm" value="+" onclick="show_add_area_form()" ></div>
				<table class="table table-bordered table-striped table-sm" >
					<tr>
						<td>Area</td>
						<td>Edit/delete</td>
					</tr>
					<tbody id="areas_list_div">
					</tbody>
				</table>
			</td>
		</tr>	
	</table>
</div>

<table>
	<tr>
		<td>
			<pre id="states_list_tree" ></pre>
		</td>
			<td>
			<pre id="cities_list_tree" ></pre>
		</td>
			<td>
			<pre id="areas_list_tree" ></pre>
		</td>
	</tr>
	</table>

<script>

	function show_add_state_form(){
		document.getElementById("add_state_div").style.display = 'block';
	}
	function hide_add_state_form(){
		document.getElementById("add_state_div").style.display = 'none';
		document.getElementById("new_state").value = "";
	}

	function add_state(){
		var state = document.getElementById("new_state").value;
		vpostdata = "action=add_state&state="+encodeURIComponent(state);

		data_con = new XMLHttpRequest();
		data_con.open("POST","?",true);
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
		data_con.open( "POST", "?", true );
		data_con.onload = function(){
			states_list = JSON.parse( this.responseText );
			console.log( states_list );
			generate_state_list();
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send( "action=load_states" );
	}

	selected_state = 1;
	function select_state(si){
		var selected_state = si;
		load_cities(selected_state);

	}

	var cities_list =[];
	function load_cities(selected_state){
		//alert(selected_state);
		data_con = new XMLHttpRequest();
		data_con.open( "POST", "?", true );
		data_con.onload = function(){
			cities_list = JSON.parse( this.responseText );
			//console.log( cities_list );
			generate_city_list();
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send( "action=load_cities&state_id="+encodeURIComponent(selected_state) );
	}

	function generate_state_list(){
		var str = "";
		var option = "";
		for(var i=0;i<states_list.length;i++){
		
			str = str + `<tr>
				<td><a href='#' onclick = "select_state(`+ states_list[i]['id'] +`)">` + states_list[i]['state'] + `</td>
				<td>
				<input type="button" value="E" onclick="show_edit_state_form(`+i+`)" >
				<input type="button" value="X" onclick="delete_state(`+i+`)" >
				</td>
			</tr>`;
			
			option=option + `<option value="`+ states_list[i]['id'] +`">`+states_list[i]['state']+`</option>`
		}
		
		//console.log(option);
		document.getElementById("states_list_div").innerHTML = str;
		document.getElementById("states_list_tree").innerHTML = JSON.stringify(states_list,null,4);
		document.getElementById("new_city_state").innerHTML = option;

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
		data_con.open( "POST", "?", true );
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
		data_con.open( "POST", "?", true );
		data_con.onload = function(){
			if( this.responseText == "success" ){
				states_list.splice( deleting_state_id,1 );
				generate_state_list();
				load_cities();
			}else{
				alert("There was an error");		
			}
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send( "action=delete_state&state_id="+states_list[vi]['id']  );	
	}

	function show_add_city_form() {
		document.getElementById("add_city_div").style.display = 'block';
	}

	function hide_add_city_form(){
		document.getElementById("add_city_div").style.display = 'none';
		document.getElementById("new_city").value = "";
	}

	selected_city = 1;
	function select_city(ci){
		var selected_city = ci;
		load_areas(selected_city);

	}

	var areas_list =[];
	function load_areas(selected_city){
		//alert(selected_city);
		data_con = new XMLHttpRequest();
		data_con.open( "POST", "?", true );
		data_con.onload = function(){
			areas_list = JSON.parse( this.responseText );
			//console.log( areas_list );
			generate_area_list();
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send( "action=load_areas&city_id="+encodeURIComponent(selected_city) );
	}

	function add_city() {
		var state_id = document.getElementById("new_city_state").value;
		var city = document.getElementById("new_city").value;
		//alert(city);

		vpostdata = "action=add_city&state_id="+encodeURIComponent(state_id)+"&city="+encodeURIComponent(city);
		data_con.open("POST","?",true);
		data_con.onload = function() {
			if(this.responseText = "success"){
				load_cities(state_id);
				hide_add_city_form();
			}else{
				console.log("fail");
			}
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send(vpostdata);	
	}

	function generate_city_list(){
		var str = "";
		var option = "";
		console.log(cities_list);
		for(var i=0;i<cities_list.length;i++){
			str = str + `<tr>
			<td><a href='#' onclick = "select_city(`+ cities_list[i]['id'] +`)">` + cities_list[i]['city'] + `</td>
			<td>
				<input type="button" value="E" onclick="show_edit_city_form(`+i+`)" >
				<input type="button" value="X" onclick="delete_city(`+i+`)" >
				</td>
			</tr>`;
			option=option + `<option value="`+ cities_list[i]['id'] +`">`+cities_list[i]['city']+`</option>`
		}
		//console.log(str);
		document.getElementById("cities_list_div").innerHTML = str;
		document.getElementById("cities_list_tree").innerHTML = JSON.stringify(cities_list,null,4);
		document.getElementById("new_area_city").innerHTML = option;

	}

		var editing_city_id = 0;
	function hide_edit_city_form(){
		document.getElementById("edit_city_div").style.display = 'none';
	}

	function show_edit_city_form(cid){
		editing_city_id = cid;
		document.getElementById("edit_city_div").style.display = 'block';
		document.getElementById("edit_city").value = cities_list[ editing_city_id ]['city'];
	}

	function edit_city(){
		cities_list[editing_city_id]['city'] = document.getElementById("edit_city").value;
		vpostdata = "action=edit_city&state_id="+cities_list[editing_city_id]['state_id']+ "&city="+cities_list[editing_city_id]['city'];

		data_con = new XMLHttpRequest();
		data_con.open( "POST", "?", true );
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
		data_con.open( "POST", "?", true );
		data_con.onload = function(){
			if( this.responseText == "success" ){
				cities_list.splice( deleting_city_id,1 );
				generate_city_list();
			}else{
				alert("There was an error");		
			}
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send( "action=delete_city&state_id=" + cities_list[vi]['id'] );	
	}


function show_add_area_form(){
	document.getElementById("add_area_div").style.display = 'block';
}

function hide_add_area_form(){
	document.getElementById("add_area_div").style.display = 'none';
	document.getElementById("new_area").value = "";
}

function  add_area() {
	var city_id = document.getElementById("new_area_city").value;
	var area = document.getElementById("new_area").value;

	vpostdata = "action=add_area&city_id="+encodeURIComponent(city_id)+ "&area="+encodeURIComponent(area);
	data_con.open("POST","?",true);
	data_con.onload = function(){
		if(this.responseText = "success"){
			load_areas(city_id);
			hide_add_area_form();
		}else{
		console.log("fail");
		}
	}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send(vpostdata);	
}

function generate_area_list() {
	var str = "";
	for(var i=0;i<areas_list.length;i++){
		str = str + `<tr>
		<td>`+areas_list[i]['area']+`</td>
		<td>
		<input type="button" value="E" onclick="show_edit_area_form(`+i+`)">
		<input type="button" value="X" onclick="delete_area(`+i+`)">
		</td></tr>`;
	}
	document.getElementById("areas_list_div").innerHTML = str;
	document.getElementById("areas_list_tree").innerHTML = JSON.stringify(areas_list,null,4);
}


		var editing_area_id = 0;
	function hide_edit_area_form(){
		document.getElementById("edit_area_div").style.display = 'none';
	}

	function show_edit_area_form(aid){
		editing_area_id = aid;
		document.getElementById("edit_area_div").style.display = 'block';
		document.getElementById("edit_area").value = areas_list[ editing_area_id ]['area'];
	}
	
	function edit_area(){
		areas_list[editing_area_id]['area'] = document.getElementById("edit_area").value;
		vpostdata = "action=edit_area&city_id="+areas_list[editing_area_id]['city_id']+ "&area="+areas_list[editing_area_id]['area'];

		data_con = new XMLHttpRequest();
		data_con.open( "POST", "?", true );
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
		data_con.open( "POST", "?", true );
		data_con.onload = function(){
			if( this.responseText == "success" ){
				areas_list.splice( deleting_area_id,1 );
				generate_area_list();
			}else{
				alert("There was an error!");		
			}
		}
		data_con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
		data_con.send( "action=delete_area&city_id=" + areas_list[vi]['id'] );	
	}


load_states();



</script>
</body>
</html>
