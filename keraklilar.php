//1
php .\while.php

//2
$i = 1;
$isumma = 0;
while ($i <= 100){
    $summa += $i;
    $i++;
}
echo "Yig'indi: $summa";

//3
function summa($n): int {
    $summa = 0;
    for($i = 1; $i <= $n; $i++){
    }
    return $summa;
}

echo summa(n: 12);

//4
$ git config user.name

//4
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

//5
php -S localhost:8000