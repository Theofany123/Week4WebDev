<?php

class mobil {
    protected $id, $merk, $warna, $tahun, $KapasitasPenumpang, $foto, $besarDiskon, $hargaSetelahDiskon;

    public function __construct($id = null, $merk = null, $warna = null, $tahun = null, $KapasitasPenumpang = null, $foto = null, $besarDiskon = null, $hargaSetelahDiskon = null) {
        $this->id = $id;
        $this->merk = $merk;
        $this->warna = $warna;
        $this->tahun = $tahun;
        $this->KapasitasPenumpang = $KapasitasPenumpang;
        $this->foto = $foto;
        $this->besarDiskon = $besarDiskon;
        $this->hargaSetelahDiskon = $hargaSetelahDiskon;
    }

    public function setMerk($merk) {
        $this->merk = $merk;
    }
    public function getMerk() {
        return $this->merk;
    }

    public function setWarna($warna) {
        $this->warna = $warna;
    }
    public function getWarna() {
        return $this->warna;
    }

    public function setTahun($tahun) {
        $this->tahun = $tahun;
    }
    public function getTahun() {
        return $this->tahun;
    }

    public function setKapasitasPenumpang($KapasitasPenumpang) {
        $this->KapasitasPenumpang = $KapasitasPenumpang;
    }
    public function getKapasitasPenumpang() {
        return $this->KapasitasPenumpang;
    }

    public function setFoto($foto) {
        $this->foto = $foto;
    }
    public function getFoto() {
        return $this->foto;
    }

    public function setBesarDiskon($besarDiskon) {
        $this->besarDiskon = $besarDiskon;
    }
    public function getBesarDiskon() {
        return $this->besarDiskon;
    }

    public function setHargaSetelahDiskon($hargaSetelahDiskon) {
        $this->hargaSetelahDiskon = $hargaSetelahDiskon;
    }
    public function getHargaSetelahDiskon() {
        return $this->hargaSetelahDiskon;
    }


    public function tampilkanData() {
        echo "merk: " . $this->merk . "<br>";
        echo "warna: " . $this->warna . "<br>";
        echo "tahun: " . $this->tahun . "<br>";
        echo "KapasitasPenumpang: " . $this->KapasitasPenumpang . "<br>";
        echo "foto: " . $this->foto . "<br>";
    }
}
?>
