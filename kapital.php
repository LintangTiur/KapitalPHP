<?php
echo "<h2>Daftar Nama Kapital</h2>";

// daftar nama siswa
$daftar_nama = "Lintang, Rasyid, Fedros, Iqbal, Muazham.";

// Ubah string menjadi array
$nama_siswa = explode(",", $daftar_nama);

// Tampilkan setiap nama dalam huruf besar
foreach ($nama_siswa as $nama) {
    echo strtoupper($nama) . "<br>";
}
?>
