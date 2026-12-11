<?php

namespace Pbo\Marketplace;

class ProdukFashion extends Produk {
    protected $ukuran;

    public function __construct($kode, $nama, $harga, $stok, $ukuran) {
        parent::__construct($kode, $nama, $harga, $stok);
        $this->ukuran = $ukuran;
    }

    public function pajak() {
        return 5;
    }
}