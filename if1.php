<?php
$yosh = 14;
/*if ($yosh >= 18) {
    echo "Siz voyaga yetgansiz";
}
if ($yosh < 18) {
    echo "Siz voyaga yetmagansiz";
}
if ($yosh >= 18) {
    echo "Siz voyaga yetgansiz";
} else {
    echo "Siz voyaga yetmagansiz";
}*/
$ball = 90;
if ($ball >= 100) {
    echo "Yaxshi";
}
if ($ball < 100) {
    echo "A'lo";
}
if ($ball = 100) {
    echo "Qoniqarli";
}
$ball = 90;
if ($ball >= 90) {
    echo "a'lo";
}elseif($ball >= 70){
    echo "yaxshi";
}elseif($ball >= 50){
    echo "Qoniqarli";
}else {
    echo "Imtihondan yiqildingiz";
}
$login = "Admin";
$Parol = "123456";
if($login == "Admin" && $Parol == "123456"){
    echo "Xush kelibsiz";
} else {
    echo "Login yoki Parol xato";
}
echo "\n";
$a = 20;
$b = 15;
if ($a >= $b) {
    echo "$a katta $b dan";
}
    echo 20 % 15;
    echo "\n";
    echo $a % $b;
    echo "\n";
    var_dump(value: $a == $b);


    echo "\n";

    $a = 45;
    $b = 49;

    if ($x == $y) {
        echo "Bu sonlar teng";
    }elseif($x > $y) {
        echo "$x katta $y dan";
    }else {
        echo "$x kichik $y dan";
    }

    $ball = 5;
    if($ball == 5) {
        echo "A'lo";
    }
elseif($ball == 4) {
    echo "Yaxshi";
}
elseif($ball == 3) {
    echo "Qoniqarli";
}
elseif($ball == 2) {
    echo "Qoniqarsiz";
}
elseif($ball == 2) {
    echo "Bunday baxo mavdud emas";
}