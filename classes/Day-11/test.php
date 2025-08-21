<html>
<body>

    <?php
        $name="satish jonnada";
        
        echo "<h2>PHP is Fun!</h2>";
        echo "Hello world!<br>";
        echo "I'm about to learn PHP!<br>";
        echo "This ", "string ", "was ", "made ", "with multiple parameters.";
        echo "<h2>my name is $name </h2>";
        echo  "name type is ",var_dump($name);   
    ?>
    <div style="display: flex; gap:20px;">
        <div >
            <?php 
                for($i=0;$i<5;$i++){
                    for($j=0;$j<=$i;$j++){
                        echo '*';
                    }
                    echo '<br>';
                }
            ?>
        </div>
        <div>
            <?php
                for($i=1;$i<6;$i++){
                    for($j=1;$j<=$i;$j++){
                        echo "$j";
                    }
                    echo '<br>';
                }
            ?>
        </div>
    </div> 

</body>
</html>