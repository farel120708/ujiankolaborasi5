<h1 class="mt-4">Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <?php
                echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategori"));
                ?>
                total kategori
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="#"></a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">
                <?php
                echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM buku"));
                ?>
                total buku
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="#"></a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <!-- Bagian Total Ulasan telah dihapus -->

    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">
                <?php
                echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM user"));
                ?>
                total user
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="#"></a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<h2 class="mt-5">Cover Buku Terbaru</h2>
<div class="row">
    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM buku LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori WHERE gambar IS NOT NULL AND gambar != '' ORDER BY id_buku DESC LIMIT 6");
    while ($data = mysqli_fetch_array($query)) {
        ?>
        <div class="col-md-2 mb-4">
            <div class="card">
                <img src="assets/img/buku/<?php echo $data['gambar']; ?>" class="card-img-top" alt="<?php echo $data['judul']; ?>" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h6 class="card-title"><?php echo $data['judul']; ?></h6>
                    <p class="card-text text-muted"><?php echo $data['kategori']; ?></p>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <td width="200">Nama</td>
                <td width="1">:</td>
                <td><?php echo $_SESSION['user']['nama'] ?></td>
            </tr>
            <tr>
                <td width="200">Level User</td>
                <td width="1">:</td>
                <td><?php echo $_SESSION['user']['level'] ?></td>
            </tr>
            <tr>
                <td width="200">Tanggal Login</td>
                <td width="1">:</td>
                <td><?php echo date('d-m-Y') ?></td>
            </tr>
        </table>
    </div>
</div>
