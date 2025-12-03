<?php
echo 1;
echo 2;
echo 3;
echo 4;
echo 5;
echo "\n";

$i = 1;
while ($i <= 5){
    echo $i. ", ";
    $i++;
}
echo "\n";
$i = 5;
while ($i <= 10){
    echo $i. ", ";
    $i += 5;
}
$i = 5;
while ($i <= 100){
    echo $i. ", ";
    if($x == 40){
        break;
    }
    $x += 5;
}
echo "\n";
$i = 0;
while ($i < 10){
    $i++;
    if($i == 3)continue;
    echo $i. ", ";
}

$i = 1;
while ($i < 6):
    echo $i;
    $i++;
endwhile;

echo "\n";

$i = 1;
do{
    echo $i;
    $i++;
} while ($i < 6);


echo "\n";
for($i = 1; $i <= 15; $i++){
    echo $i.", ";
}
for($i = 1; $i <= 15; $i+=2){
    echo $i.", ";
}
