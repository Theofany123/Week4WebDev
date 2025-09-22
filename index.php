<?php
require_once 'kendaraan.php';
require_once 'Diskonmobil.php';
require_once 'Toko.php';

$mobil1 = new mobil("Toyota","Toyota", "Merah", 2020, 5, "toyota.jpg");

$mobil2 = new mobilDiskon();
$mobil2->setMerk("Honda");
$mobil2->setWarna("Biru");
$mobil2->setTahun(2021);
$mobil2->setKapasitasPenumpang(4);
$mobil2->setFoto("tayo.jpg");
$mobil2->setBesarDiskon(10); 
$mobil2->setHargaSetelahDiskon(270000000); // Harga setelah diskon
$toko1 = new Toko("300000000", $mobil1);
$toko2 = new Toko("700000000", $mobil2);

$toko1->tampilkanHarga();
$toko2->tampilkanHarga();
?>