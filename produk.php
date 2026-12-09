<?php
class Produk
{
    private string $kode; private string $nama; private float $harga; private int $stok;
    public function __construct(string $kode,string $nama,float $harga,int $stok)
    { $this->kode=$kode; $this->nama=$nama; $this->harga=$harga; $this->stok=$stok; }
    public function ubahHarga(float $hargaBaru): void { if($hargaBaru>=0)$this->harga=$hargaBaru; }
    public function tambahStok(int $jumlah): void { if($jumlah>0)$this->stok+=$jumlah; }
    public function tampilkanInfo(): void
    { echo '<p>Kode: '.htmlspecialchars($this->kode).'<br>Nama: '.htmlspecialchars($this->nama).'<br>Harga: Rp '.number_format($this->harga,0,',','.').'<br>Stok: '.$this->stok.'</p>'; }
}
$produk=new Produk('P001','Keyboard',150000,10); echo '<h2>Informasi Produk</h2>'; $produk->tampilkanInfo();
$produk->ubahHarga(175000); $produk->tambahStok(5); echo '<h3>Setelah harga dan stok diperbarui</h3>'; $produk->tampilkanInfo();
