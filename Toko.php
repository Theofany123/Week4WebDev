<?php
require_once 'kendaraan.php';

class Toko {
    protected mobil $mobil;
    protected $hargaMobil;

    public function __construct($hargaMobil = null , mobil $mobil = null) {
        $this->hargaMobil = $hargaMobil;
        $this->mobil = $mobil;
    }

    public function setHargaMobil($hargaMobil) {
        $this->hargaMobil = $hargaMobil;
    }

    public function getHargaMobil() {
        return $this->hargaMobil;
    }

    public function setMobil(mobil $mobil) {
        $this->mobil = $mobil;
    }

    public function getMobil() {
        return $this->mobil;
    }

    public function tampilkanHarga() {
        echo "Harga Mobil: " . $this->hargaMobil . "<br>";
        echo "mobil:<br>";
        $this->mobil->tampilkanData();
        echo "<hr>"; 
   }
}
?>