<?php
namespace Pbo\Marketplace;

interface ProdukInterface {
    public function pajak();
    public function total();
}
class Produk implements ProdukInterface {

}
public function __construct($kode, $nama, $harga, $stok, $garansi) {
    parent::__construct($kode, $nama, $harga, $stok);
    $this->garansi = $garansi;
}
public function pajak() {
    return 11; // persen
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
        return 5; // persen, beda dari elektronik
    }
}
<?php

require('./PropertyConstant.php');
require('./ProdukInterface.php');
require('./produkelektronik.php');
require('./ProdukFashion.php');

use Pbo\Marketplace\ProdukInterface;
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

