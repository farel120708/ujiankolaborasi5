<?php
include "koneksi.php";

$query = "ALTER TABLE buku ADD gambar VARCHAR(255)";

if (mysqli_query($koneksi, $query)) {
    echo "Kolom gambar berhasil ditambahkan.";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
