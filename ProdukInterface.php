<?php
namespace Pbo\Marketplace;

interface ProdukInterface {
    public function pajak();
    public function total();
}
<?php

namespace Pbo\Marketplace;

require_once __DIR__ . '/ProdukInterface.php';

class Produk implements ProdukInterface {
    public $kode;
    public $nama;
    public $harga;
    public $stok;

    public function __construct($kode, $nama, $harga, $stok) {
        // ...
    }

    public function pajak() {
        // ...
    }

    public function total() {
        // ...
    }
}
<?php

namespace Pbo\Marketplace;

class ProdukElektronik extends Produk {

    protected int $garansi;

    public function __construct($kode, $nama, $harga, $stok, $garansi) {
        parent::__construct($kode, $nama, $harga, $stok);
        $this->garansi = $garansi;
    }

    public function setGaransi($garansi){
        $this->garansi = $garansi;
        return $this;
    }
    public function getGaransi() {
        return $this->garansi;
    }

    // Override pajak: elektronik 11%
    public function pajak() {
        return 11;
    }

    public function info() {
        return parent::info() . " | Garansi: " . $this->garansi . " bulan";
    }
}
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
<?php

require('./ProdukInterface.php');
require('./PropertyConstant.php');
require('./produkelektronik.php');
require('./ProdukFashion.php');

use Pbo\Marketplace\Produk;
use Pbo\Marketplace\ProdukElektronik;
use Pbo\Marketplace\ProdukFashion;

$daftar = [
    new Produk('P0001', 'Mouse', 150000, 10),
    new ProdukElektronik('P0002', 'Laptop', 10000000, 5, 24),
    new ProdukFashion('P0003', 'Kemeja', 200000, 20, 'L'),
];

foreach ($daftar as $p) {
    echo "Produk: " . $p->nama . "<br/>";
    echo "Harga: RP. " . $p->harga . "<br/>";
    echo "Pajak : " . $p->pajak() . "%<br/>";
    echo "Total harga setelah pajak: RP. " . $p->total() . "<br/><br/>";
}