<?php
$i = 1;
while ($i <= 20){
    echo $i. ", ";
    $i++;
}
echo "\n";
$i = 20;
while ($i <= 140){
    echo $i. ", ";
    $i += 5;
}
echo "\n";
for($i = 1; $i <= 21; $i++){
    echo $i.", ";
}
for($i = 1; $i <= 21; $i+=2){
    echo $i.", ";
}
echo "\n";
for($i = 1;$i <= 20; $i++){
    if ($i % 2 == 0){
         echo $i. ", ";
    }
}
echo "\n";
for($i = 20; $i >=1; $i--){
     echo $i. ", ";
}
echo "\n";
for($i = 100; $i >=1; $i--){
     echo $i. ", ";
}
$i = 1;
$isumma = 0;
while ($i <= 50){
    $summa += $i;
    $i++;
}
echo "Yig'indi: $summa";
// $i = 1;
// $isumma = 0;
// while ($i <= 100){
//     $summa += $i;
//     $i++;
// }
// echo "Yig'indi: $summa";
