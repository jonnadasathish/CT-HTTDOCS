<?php 
    $jsonobj='{"name": "satish","age": 23,"email": "jonnadasatish444@gmail.com"}';
    $arr=json_decode($jsonobj,true);
    var_dump(json_decode($jsonobj));
    echo '<br>';
    echo $arr["name"]. "<br>"; 
    foreach($arr as $key => $val){
        echo $key . "=>" .  $val. "<br>";
    }
?>