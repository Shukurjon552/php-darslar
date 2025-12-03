<?php

if(isset($_COOKIE['ism'])){
    echo "Salom Sarvar ". $_COOKIE['ism'];
} else {
    echo "Cookie topilmadi";
}