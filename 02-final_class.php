<?php
final class Kendaraan {
    public function berjalan() {
        echo "Kendaraan sedang berjalan";
    }
#class Mobil extends Kendaraan {
#public function berjalan() {
    #echo "Mobil sedang berjalan"; JIKA MEMAKAI CLAS MOBIL MAKA ERROR
}
$objek = new Kendaraan();
$objek->berjalan();
