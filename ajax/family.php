<?php
$q = intval($_GET['q']);

$con = mysqli_connect('localhost','root','');
if( mysqli_connect_error() ){
    echo "Db Connect Error: ". mysqli_connect_error();
    exit;
}

mysqli_select_db($con,"test");
$sql="SELECT * FROM emp WHERE e_id = '".$q."'";
$result = mysqli_query($con,$sql);

echo "<style>
      table {
          border-collapse: collapse;
          width: 80%;
          margin: 20px auto;
          font-family: Arial, sans-serif;
      }
      th, td {
          border: 1px solid #ccc;
          text-align: left;
          padding: 8px;
      }
      th {
          background-color: #4CAF50;
          color: white;
      }
      tr:nth-child(even) {
          background-color: #f2f2f2;
      }
  </style>";

echo "<table>
<tr>
<th>employye id</th>
<th>employee name</th>
<th>salary</th>
<th>commision</th>
<th>Job</th>
</tr>";
while($row = mysqli_fetch_array($result)) {
  echo "<tr>";
  echo "<td>" . $row['e_id'] . "</td>";
  echo "<td>" . $row['e_name'] . "</td>";
  echo "<td>" . $row['e_sal'] . "</td>";
  echo "<td>" . $row['e_comm'] . "</td>";
  echo "<td>" . $row['e_job'] . "</td>";
  echo "</tr>";
}
echo "</table>";

mysqli_close($con);

?>