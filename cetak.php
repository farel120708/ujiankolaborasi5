<h2 align="center">Laporan Peminjaman Buku</h2>

<style>
    .denda-red {
        color: red !important;
        font-weight: bold !important;
    }
    @media print {
        .denda-red {
            color: red !important;
            -webkit-print-color-adjust: exact;
            font-weight: bold;
        }
    }
</style>

<table border="1" cellspacing="0" cellpadding="5" width="100%">
    <tr>
        <th>No</th>
        <th>User</th>
        <th>Buku</th>
        <th>Tanggal Peminjaman</th>
        <th>Tanggal Jatuh Tempo</th>
        <th>Tanggal Pengembalian</th>
        <th>Status Peminjaman</th>
        <th>Denda</th>
    </tr>

    <?php
    include "koneksi.php";

    $query = mysqli_query($koneksi, 
        "SELECT * FROM peminjaman 
         LEFT JOIN user ON user.id_user = peminjaman.id_user 
         LEFT JOIN buku ON buku.id_buku = peminjaman.id_buku"
    );

    $i = 1;
    while ($data = mysqli_fetch_array($query)) {
    ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['judul']; ?></td>
            <td><?php echo $data['tanggal_peminjaman']; ?></td>
            <td><?php echo $data['tanggal_jatuh_tempo']; ?></td>
            <td><?php echo $data['tanggal_pengembalian']; ?></td>
            <td><?php echo $data['status_peminjaman']; ?></td>
            <td class="<?php echo $data['denda'] > 0 ? 'denda-red' : ''; ?>"><?php echo $data['denda'] ? 'Rp ' . number_format($data['denda']) : '-'; ?></td>
        </tr>
    <?php
    }
    ?>
</table>

<script>
    window.print();
    setTimeout(function(){
        window.close();
    }, 100);
</script>
