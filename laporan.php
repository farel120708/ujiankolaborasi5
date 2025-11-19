<div class="card">
    <h1 class="mt-4">Laporan Peminjaman Buku</h1>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <a href="cetak.php" target="_blank" class="btn btn-primary">
                    <i class="fa fa-print"></i> Cetak Data
                </a>
                <table class="table table-bordered" id="datatable" width="100%" cellspacing="0">
                    <tr>
                        <th>No</th>
                        <th>Nama_pengguna</th>
                        <th>Buku</th>
                        <th>Tanggal Peminjaman</th>
                        <th>Tanggal Jatuh Tempo</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Status Peminjaman</th>
                        <th>Denda</th>
                    </tr>

                    <?php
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
                            <td style="color: <?= $data['denda'] > 0 ? 'red' : 'inherit'; ?>; font-weight: <?= $data['denda'] > 0 ? 'bold' : 'normal'; ?>;"><?php echo $data['denda'] ? 'Rp ' . number_format($data['denda']) : '-'; ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
</div>
