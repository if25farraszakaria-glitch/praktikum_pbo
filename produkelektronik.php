<?php

namespace Pbo\Marketplace;

// CLASS ANAK: mewarisi semua isi class Produk
class ProdukElektronik extends Produk {

    // property khusus produk elektronik
    protected int $garansi; // dalam bulan

    public function __construct() {
        parent::__construct(); // memanggil constructor class induk
    }

    // setter dan getter khusus
    public function setGaransi($garansi){
        $this->garansi = $garansi;
        return $this;
    }
    public function getGaransi() {
        return $this->garansi;
    }

    // Override: menimpa method info() milik induk, lalu menambah info garansi
    public function info() {
        return parent::info() . " | Garansi: " . $this->garansi . " bulan";
    }
}