<?php
class Mobil
{
    private string $warna; private string $merk; private float $harga;
    public function __construct(string $warna='Biru', string $merk='BMW', float $harga=10000000)
    { $this->warna=$warna; $this->merk=$merk; $this->harga=$harga; }
    public function gantiWarna(string $warnaBaru): void { $this->warna=$warnaBaru; }
    public function tampilkanInfo(): void
    { echo 'Merk: '.htmlspecialchars($this->merk).'<br>Warna: '.htmlspecialchars($this->warna).'<br>Harga: Rp '.number_format($this->harga,0,',','.'); }
}
$mobilA=new Mobil(); $mobilB=new Mobil('Hijau','Toyota',250000000);
echo '<h3>Mobil pertama</h3>'; $mobilA->tampilkanInfo();
$mobilA->gantiWarna('Merah'); echo '<h3>Mobil pertama setelah ganti warna</h3>'; $mobilA->tampilkanInfo();
echo '<h3>Mobil kedua</h3>'; $mobilB->tampilkanInfo();
