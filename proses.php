<?php
$nama = $_POST['nama'];
$produk = $_POST['produk'];
$jumlah = $_POST['jumlah'];

$harga = 0;
if ($produk == "Polo Shirt Oversize Rugby") {
    $harga = 320000000;
} elseif ($produk == "Celana Pendek Carpenter") {
    $harga = 16000000;
}

$total = $harga * $jumlah;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Output Transaksi</title>
</head>
<body bgcolor="#f5fffa">
  <div align="center" style="background-color:#2E8B57; color:white; padding:10px;">
    <h1>Hasil Transaksi</h1>
  </div>
  <hr>

  <p><b>Nama Pembeli:</b> <?php echo $nama; ?></p>
  <p><b>Produk:</b> <?php echo $produk; ?></p>
  <p><b>Jumlah:</b> <?php echo $jumlah; ?></p>
  <p><b>Total Harga:</b> Rp <?php echo number_format($total, 0, ',', '.'); ?></p>

  <br>
  <a href="index.html">Kembali ke Beranda</a>
</body>
</html>
