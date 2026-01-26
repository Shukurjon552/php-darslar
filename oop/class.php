<?php
// Class yaratish
class Car {
    public $model;
    public $color;
    public $probeg;
public function drive(){
    echo "Mashina harakatlanyapti";
}
}
// Object yaratish
$bmw = new Car();
$bmw->model = "BMW X5";
$bmw->color = "Black";
$bmw->probeg = 0;
// Object qiymatlarini olish
print_r($bmw);
echo "<br>";
var_dump($bmw);
echo "<br>";
echo "Mashina modeli: ".$bmw->model."<br>";
echo "Mashina rangi: ".$bmw->color."<br>";



?>