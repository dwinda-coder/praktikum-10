<?php
class Pegawai {
    private $nip;
    private $nama;
    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }
    final public function getNip() { return $this->nip; }
    public function getNama() { return $this->nama; }
    public function setNama($nama) { $this->nama = $nama; }
    public function hitungGaji() { return 0; }
    public function jenis() { return '-'; }
}
class PegawaiTetap extends Pegawai {
    public function hitungGaji() { return 6000000; }
    public function jenis() { return 'Tetap'; }
}
class PegawaiKontrak extends Pegawai {
    public function hitungGaji() { return 4000000; }
    public function jenis() { return 'Kontrak'; }
}
final class LaporanPegawai {
    public function tampilkan(array $daftar) {
        echo "<table border='1' cellpadding='6'>";
        echo "<tr><th>NIP</th><th>Nama</th><th>Jenis</th><th>Gaji</th></tr>";
        foreach ($daftar as $p) {
            echo "<tr><td>" . $p->getNip() . "</td><td>" . $p->getNama()
               . "</td><td>" . $p->jenis() . "</td><td>Rp "
               . number_format($p->hitungGaji(), 0, ',', '.') . "</td></tr>";
        }
        echo "</table>";
    }
}
$data = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];
(new LaporanPegawai())->tampilkan($data);