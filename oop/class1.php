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
$truck = new Car();
$truck->model = "JENTRA";
$truck->color = "Black";
$truck->probeg = 10;
// Object qiymatlarini olish
print_r($truck);
echo "<br>";
var_dump($truck);
echo "<br>";
echo "Mashina modeli: ".$truck->model."<br>";
echo "Mashina rangi: ".$truck->color."<br>";
?>