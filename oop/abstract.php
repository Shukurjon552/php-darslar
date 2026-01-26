<?php

abstract class Animal {
    public function eat(){
        return "Hayvon ovqat yemoqda!<br>";
    }
    abstract public function sound();
}

class Dog extends Animal {
    public function sound(){
        return "Wow wow<br>";
    }

}
