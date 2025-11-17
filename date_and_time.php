<?php 
date_default_timezone_set("Asia/Toshkent");
echo "Hozirgi sana:". date("Y-m-d")."<br>"; 
echo "Hozirgi sana:". date("Y m d")."<br>"; 
echo "Hozirgi sana:". date("Y.m.d")."<br>"; 
echo "Hozirgi sana:". date("d-m-Y")."<br>"; 
echo "Hozirgi sana:". date("d-m-y")."<br>";
echo "Hozirgi sana:". date("D-m-y")."<br>";
echo "Hozirgi sana:". date("D-M-Y")."<br>";
echo "Hozirgi vaqt:". date("H:i:s")."<br>";
echo "Hozirgi vaqt:". date("H:i:s")."<br>";
echo "Hozirgi vaqt:". date("H:i:s")."<br>";
echo "Hozirgi vaqt:". date("H:i:sa")."<br>";
echo "Hozirgi vaqt:". date("l")."<br>";
echo "Hozirgi sana va vaqt:". date("H:i d.m.Y")."<br>";
echo "Hozirgi sana va vaqt:". date("d.m.Y")."<br>";
echo "Hozirgi sana:". date("d F Y")."<br>";
//Unix time
echo "Unix time: ".time()."<br>";
echo "Unix time: ".strtotime("2025-11-14")."<br>";
echo "Unix time: ". date("d.m.Y",strtotime ("2025-11-14"))  ."<br>";
echo "Unix time: ". date("d.m.Y",strtotime ("+7 year"))  ."<br>";
echo "Unix time: ".date ("d.m.Y",time())  ."<br>";