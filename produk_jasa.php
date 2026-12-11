<?php

require_once('./jasa.php');
require_once('./virtualAccount.php');
require_once('./qris.php');

use Pbo\marketplace\jasa;
use Pbo\marketplace\virtualAccount;
use Pbo\marketplace\qris;

//object
$produk = new jasa();

$produk->setKode('P0001')
       ->setNama('Laptop')
       ->setHarga(100000000)
       ->setStok(5);

//hasil
echo "Produk: ". $produk->getNama();
echo "<br/>";

echo "Harga: Rp.". $produk->getHarga();
echo "<br/>";

echo "Stok: ". $produk->getStok();
echo "<br/>";

echo "Pajak: ". $produk->pajak(). "%";
echo "<br/>";

echo "Total Harga Setelah Pajak: Rp.". $produk->total();

echo "<br/>";
echo "Metode Pembayaran: ". $produk->payment(new virtualAccount());
echo "<br>";
echo "Metode Pembayaran: ". $produk->payment(new Qris());