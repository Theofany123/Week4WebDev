<?php
require_once 'kendaraan.php';

class mobilDiskon extends mobil {
    public $besarDiskon;
    public $hargaSetelahDiskon;

    public function __construct($id = null, $merk = null, $warna = null, $tahun = null, $KapasitasPenumpang = null, $foto = null, $besarDiskon = null, $hargaSetelahDiskon = null) {
        parent::__construct($id, $merk, $warna, $tahun, $KapasitasPenumpang, $foto);  
        $this->besarDiskon = $besarDiskon;
        $this->hargaSetelahDiskon = $hargaSetelahDiskon;
    }
    public function setbesarDiskon($besarDiskon) {
        $this->besarDiskon = $besarDiskon;
    }
    public function getbesarDiskon() {
        return $this->besarDiskon;
    }
    public function sethargaSetelahDiskon($hargaSetelahDiskon) {
        $this->hargaSetelahDiskon = $hargaSetelahDiskon;
    }
    public function gethargaSetelahDiskon() {
        return $this->hargaSetelahDiskon;
    }
    public function tampilkanData() {
        parent::tampilkanData();
            echo "besarDiskon: " . $this->besarDiskon . "<br>";
            echo "hargaSetelahDiskon: " . $this->hargaSetelahDiskon . "<br>";
        }
   
}
?>