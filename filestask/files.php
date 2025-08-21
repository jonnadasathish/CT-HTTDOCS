<pre>
<?php

// $filename = "Train_details_first_50.csv";
// if(file_exists($filename)){
// //  echo 'file present <br>';
// }
// $handle = fopen($filename, "r");
// $contents = fread($handle, filesize($filename));

// // $normalizedContent = str_replace("\r\n", "\n", $contents);
// // $rows = explode('\n',$normalizedContent);



$filename = "Train_details_22122017(in).csv";
// $filename = "test.txt";
if(file_exists($filename)){
//  echo 'file present <br>';
}
$handle = fopen($filename, "r");


fseek($handle,200000);
$header = fgets($handle);
while($row = fgets($handle)){

    $line = $row;
    print_r(explode(',',$line));

    $currentPosition = ftell($handle);
    echo $currentPosition;
    echo '<br>';
}

// $contents = fread($handle, filesize($filename));
// print_r($contents);
// $header = fread($handle, 4096);
// while($row = fread($handle, 4096)){
//     $line = $row;
//     print_r(explode(',',$line));
// }




CSV

fopen (test.csv,w);

fputcsv($handle, $head);
while(){

    fputcv
}

fclose



fopen
fwrite
fclose