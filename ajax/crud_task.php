<?php
$con=mysqli_connect("localhost","root","");
if( mysqli_connect_error() ){
    echo "Db Connect Error: ". mysqli_connect_error();
    exit;
}
else{
    echo "db connected";
}
$query="select * from users";
$res = mysqli_query($con,$query);
$row = mysqli_fetch_assoc($res);
// foreach($row as $list){
//     echo "<table> 
//         <tr> 
//             <td>$list["id"]</td>
//         </tr>
//     </table>"
// }
?>
<html>
    <body>
        <table>
            <tr>
                <?php  ?>
            </tr>
        </table>
    </body>
</html>