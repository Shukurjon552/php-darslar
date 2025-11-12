<?php
//$day = "Dushanba";

switch ($day){
    case "Dushanba":
        echo "Bugun haftaning birinchi kuni ,ish kuni";
        break;
    case "Seshanba":
        echo "ishning ikkinchi kuni";
        break;
    case "Chorshanba":
        echo "ishning uchinchi kuni";
        break;
    case "Payshanba":
        echo "ishning to'rtinchi kuni";
        break;
    case "Juma":
        echo "Bugun juma ish kuni";
        break;
    case "shanba":
        echo "Shanba kuni dam olish";
        break;
    case "Yakshanba":
        echo "Bugun dam olish kuni";
        break;
    default :
    echo "Bunday hafta kuni mavjud emas";
} 
    echo "\n";
switch($day){
    case "Dushanba":
    case "Seshanba":
    case "Chorshanba":
    case "Payshanba":
    case "Juma":
        echo "ish kuni";
    case "shanba":
    case "Yakshanba":
        echo "Bugun dam olish kuni";
        break;
    default :
    echo "Bunday hafta kuni mavjud emas";
}

 $qizil = "Stop";
switch($qizil){
    case "Qizil":
        echo "Stop";
    case "Yashil":
        echo "Olg'a";
    case "Sariq":
        echo "diqqat";
    
  default :
   echo "Bunday rang mavjud emas";
}