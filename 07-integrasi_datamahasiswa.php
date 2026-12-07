<?php
// Pustaka class untuk CRUD Mahasiswa (versi integrasi Eksperimen 7).
// File ini hanya berisi deklarasi: tidak ada echo, sehingga aman di-require oleh index.php.

class Mahasiswa {
    private $nim;
    private $nama;
    private $prodi;
    private $fakultas;
    protected $ukt = 5000000;

    public function __construct($nim, $nama, $prodi = '-', $fakultas = '-') {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
        $this->fakultas = $fakultas;
    }

    final public function getNim() { return $this->nim; }
    public function getNama() { return $this->nama; }
    public function setNama($nama) { $this->nama = $nama; }
    public function getProdi() { return $this->prodi; }
    public function getFakultas() { return $this->fakultas; }

    public function hitungUKT() { return $this->ukt; }
    public function jenis() { return 'reguler'; }

    public function tampil($mode = 'lengkap') {
        if ($mode === 'lengkap') {
            return $this->nim . ' / ' . $this->nama . ' / ' . $this->prodi . ' / ' . $this->fakultas;
        }
        return $this->nim . ' / ' . $this->nama;
    }

    public function toArray() {
        return [
            'nim'      => $this->nim,
            'nama'     => $this->nama,
            'prodi'    => $this->prodi,
            'fakultas' => $this->fakultas,
            'jenis'    => $this->jenis(),
        ];
    }
}

class MahasiswaReguler extends Mahasiswa {
    public function hitungUKT() { return $this->ukt; }
    public function jenis() { return 'reguler'; }
}

class MahasiswaBeasiswa extends Mahasiswa {
    public function hitungUKT() { return $this->ukt * 0.6; }
    public function jenis() { return 'beasiswa'; }
}

final class LaporanMahasiswa {
    public function tampilkan(Mahasiswa $mhs) {
        echo "NIM : " . $mhs->getNim() . "<br>";
        echo "Nama : " . $mhs->getNama() . "<br>";
        echo "UKT : " . $this->formatUKT($mhs);
        echo "<hr>";
    }

    public function formatUKT(Mahasiswa $mhs) {
        return 'Rp ' . number_format($mhs->hitungUKT(), 0, ',', '.');
    }
}

/**
 * Penyimpanan array (tanpa database). Data dititipkan ke $_SESSION oleh pemanggil.
 */
class DataMahasiswa {
    private $data = [];

    public function __construct(array $data = []) {
        foreach ($data as $row) {
            $this->data[(int) $row['id']] = $row;
        }
    }

    public function semua() {
        return array_values($this->data);
    }

    public function cari($id) {
        return $this->data[(int) $id] ?? null;
    }

    public function tambah(Mahasiswa $m) {
        $this->pastikanNimUnik($m->getNim());
        $id = $this->data ? max(array_keys($this->data)) + 1 : 1;
        $this->data[$id] = ['id' => $id] + $m->toArray();
    }

    public function ubah($id, Mahasiswa $m) {
        if (!isset($this->data[$id])) {
            throw new InvalidArgumentException('Data tidak ditemukan.');
        }
        $this->pastikanNimUnik($m->getNim(), $id);
        $this->data[$id] = ['id' => $id] + $m->toArray();
    }

    public function hapus($id) {
        if (!isset($this->data[$id])) {
            throw new InvalidArgumentException('Data tidak ditemukan.');
        }
        unset($this->data[$id]);
    }

    private function pastikanNimUnik($nim, $kecualiId = 0) {
        foreach ($this->data as $id => $row) {
            if ($id !== $kecualiId && $row['nim'] === $nim) {
                throw new InvalidArgumentException('NIM sudah terdaftar.');
            }
        }
    }
}

/**
 * Factory: membuat objek Mahasiswa yang sesuai dari array (data form atau data tersimpan).
 * Melempar InvalidArgumentException jika input tidak valid.
 */
function buatMahasiswa(array $in) {
    $nim      = trim((string) ($in['nim'] ?? ''));
    $nama     = trim((string) ($in['nama'] ?? ''));
    $prodi    = trim((string) ($in['prodi'] ?? ''));
    $fakultas = trim((string) ($in['fakultas'] ?? ''));
    $jenis    = (string) ($in['jenis'] ?? 'reguler');

    if ($nim === '' || strlen($nim) > 20 || !preg_match('/^[0-9A-Za-z]+$/', $nim)) {
        throw new InvalidArgumentException('NIM wajib diisi (huruf/angka, maksimal 20 karakter).');
    }
    if ($nama === '' || mb_strlen($nama) > 100) {
        throw new InvalidArgumentException('Nama wajib diisi (maksimal 100 karakter).');
    }
    if (mb_strlen($prodi) > 100 || mb_strlen($fakultas) > 100) {
        throw new InvalidArgumentException('Prodi/fakultas maksimal 100 karakter.');
    }
    $prodi    = $prodi !== '' ? $prodi : '-';
    $fakultas = $fakultas !== '' ? $fakultas : '-';

    switch ($jenis) {
        case 'reguler':  return new MahasiswaReguler($nim, $nama, $prodi, $fakultas);
        case 'beasiswa': return new MahasiswaBeasiswa($nim, $nama, $prodi, $fakultas);
        default: throw new InvalidArgumentException('Jenis mahasiswa tidak valid.');
    }
}

function tampilUKT(Mahasiswa $m) {
    return (new LaporanMahasiswa())->formatUKT($m);
}
