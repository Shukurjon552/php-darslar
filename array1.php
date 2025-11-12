<?php
// birinchi usul
$sonlar = array(5,12,35,65,42,1,"test");
//ikkinchi usul
$sonlar = [8,45,46,8,65,66,62,5,6,8,2,"test"];
$cars = array("Volvo", "BMW", "Toyota");
//var_dump($cars);
print_r(value: $cars);
print_r(value: $sonlar);
echo $sonlar[2];
echo "/n";
echo $sonlar[4];
$sonlar[4] = 45;
echo "/n";
echo $sonlar[2];
echo "/n";
foreach($sonlar as $item){
echo $item." ";
}
// massivga yangi qiymat qo'shish;
$cars = array("Volvo", "BMW", "Toyota");
array_push($cars,  "Chevrollet");
echo "/n";
print_r(value: $cars);
$cars[] = "BYD";
print_r(value: $cars);
//Associative Arrays
$son = [4,8,"test"];
echo $son[2];
echo "/n";
$user = ["ism" => "Shukurjon","familiya" => "Qobulova", "t_yili" => 2011];
// 05.11.2025 yil
$users = [
    "ism" => "Shukurjon",
    "familiya" => "Qobulova",
    "t_yili" => "2011",
];
print_r(value: $users);
$users['familiya'] = "Ibragimov";
echo $users['familiya'];
echo "/n";
foreach($users as $key => $item){
}
$son = [];
$son['ism'] = "test";
$son[0] = 12;
$son[1] = 19;
$son['ism'] = "test";                              
print_r(value: $son);
$sonlar = [5,4,5,82,11,5,41,2,15,41,2,21,7];
array_splice($sonlar,2,2);
print_r(value: $sonlar);
