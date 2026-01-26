<?php
class Mahsulotlar {
    public $nomi;
    public $kirim_narxi;
    public $sotuv_narxi;
    public $birligi;

    public function  __construct($nomi,$kirim_narxi){
        $this->nomi = $nomi;
        $this->kirim_narxi = $kirim_narxi;
    }
    public function setBirligi($birligi){
        $this->birligi = $birligi;
    }
    public function getBirligi(){
        return $this->birligi;
    }
    public function info(){

    }
    public function mahsulotQoshish($nomi,$kirim_narxi){
    }
}