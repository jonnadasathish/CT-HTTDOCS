<?php 

error_reporting( E_ALL & ~E_NOTICE );


$con = mysqli_connect("localhost","root","","lakshmi");
	if( mysqli_connect_error() ){
		echo mysqli_connect_error();
		exit;
	}

if ($_POST['action'] == "add_state") {
	$query = "insert into state set  state = '".$_POST['state']."' ";

	$res = mysqli_query($con,$query);
	exit;
}

if($_POST['action'] == "load_state" ){

		$state = [];
		$query = "select * from state order by state";
		$res = mysqli_query($con, $query );
		while( $a = mysqli_fetch_assoc( $res)  ){
			$state[] = $a;
		}
		echo "<pre>"; print_r($state);
		echo json_encode($state);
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
			<td>State:</td>
			<td><input type="text" id="state"></td>
		</tr>
	</table>
	<input type="button" value="save" onclick="add_state()">

	
	<script>
		function add_state() {
			var state = document.getElementById('state').value;

			var test = new XMLHttpRequest();
			data = "action=add_state&state=" +encodeURIComponent(state);
			test.open("POST", "task_3.php",true);
			test.onload = function(){
				if(this.responseText = "success"){
					load_state();
					generate_state_list();
					alert("successfully saved !");
				}else{
					alert("error in database!");
				}
			}
			test.setRequestHeader("content-type","application/x-www-form-urlencoded");
			test.send(data);
		}

		var state_list = [];
		function load_state() {
			con = new XMLHttpRequest();
			con.open("POST","task_3.php",true);
			con.onload = function(){
				state_list = JSON.parse(this.responseText);
				console.log(state_list);
				generate_state_list();
			}
			con.setRequestHeader("content-type", "application/x-www-form-urlencoded");
			con.send( "action=load_state" );
		}

		function generate_state_list(){
			var str = "";
			for(var i=0;i<state_list.length;i++){
				str = str + `<tr>
				<td>`+state_list[i]['id']+`</td>
				<td>`+state_list[i]['state']+`</td>
				</tr>`
			}
			document.getElementById("state_list_div").innerHTML = str;
			document.getElementById("state_list_tree").innerHTML = JSON.stringify(state_list,null,4);
		}

	</script>

	<table border="1">
		<tr>
			<th>id</th>
			<th>State</th>
		</tr>
		<tbody id="state_list_div"></tbody>
	</table>

<pre id="state_list_tree"></pre>

</body>
</html>