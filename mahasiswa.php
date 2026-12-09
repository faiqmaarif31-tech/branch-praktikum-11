<?php
class Mahasiswa
{
    private string $nim; private string $nama; private string $programStudi;
    public function __construct(string $nim,string $nama,string $programStudi)
    { $this->nim=$nim; $this->nama=$nama; $this->programStudi=$programStudi; }
    public function ubahProgramStudi(string $programStudi): void { $this->programStudi=$programStudi; }
    public function tampilkanData(): void
    { echo '<p>NIM: '.htmlspecialchars($this->nim).'<br>Nama: '.htmlspecialchars($this->nama).'<br>Program Studi: '.htmlspecialchars($this->programStudi).'</p>'; }
}
$mhs1=new Mahasiswa('2026001','Andi','Teknik Informatika');
$mhs2=new Mahasiswa('2026002','Budi','Sistem Informasi');
$mhs3=new Mahasiswa('2026003','Citra','Manajemen Informatika');
echo '<h2>Data Tiga Mahasiswa</h2>'; $mhs1->tampilkanData(); $mhs2->tampilkanData(); $mhs3->tampilkanData();
echo '<h3>Setelah program studi mahasiswa pertama diubah</h3>'; $mhs1->ubahProgramStudi('Sistem Informasi'); $mhs1->tampilkanData(); $mhs2->tampilkanData(); $mhs3->tampilkanData();
