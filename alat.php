<?php
include("header.php");

if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses ditolak!'); window.location='dashboard.php';</script>";
}
?>

<style>

    .modal-body label {
        font-weight: 600 !important;
        color: #2F6F6D !important;
        margin-bottom: 5px !important;
    }

    .modal-body {
        max-height: 75vh !important;
        overflow-y: auto !important;
    }

    .table th {
            background: #2F6F6D;
            color: white;
        }

</style>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<main id="main" class="main">
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <?php
                // ================== PERBAIKAN ==================
                if (isset($_POST['perbaikan'])) {
                    $id = $_POST['id_alat'];

                    $data = $conn->query("SELECT * FROM talat WHERE id_alat='$id'")->fetch_assoc();

                    if ($data['stok_tersedia'] > 0) {
                        $conn->query("UPDATE talat SET stok_tersedia = stok_tersedia - 1, stok_perbaikan = stok_perbaikan + 1 WHERE id_alat='$id'");
                    }
                }

                // ================== RUSAK ==================
                if (isset($_POST['rusak'])) {
                    $id = $_POST['id_alat'];

                    $data = $conn->query("SELECT * FROM talat WHERE id_alat='$id'")->fetch_assoc();

                    if ($data['stok_perbaikan'] > 0) {
                        $conn->query("
                            UPDATE talat SET 
                            stok_perbaikan = stok_perbaikan - 1,
                            stok_rusak = stok_rusak + 1
                            WHERE id_alat='$id'
                        ");
                    }
                }

                // ================== SELESAI ==================
                if (isset($_POST['selesai'])) {
                    $id = $_POST['id_alat'];

                    $data = $conn->query("SELECT * FROM talat WHERE id_alat='$id'")->fetch_assoc();

                    if ($data['stok_perbaikan'] > 0) {
                        $conn->query("
                            UPDATE talat SET 
                            stok_perbaikan = stok_perbaikan - 1,
                            stok_tersedia = stok_tersedia + 1
                            WHERE id_alat='$id'
                        ");
                    }
                }
                if (isset($_POST['submit'])) {
                    $nama = $_POST['nama_alat'];
                    // Ambil kode terakhir
                    $query = $conn->query("SELECT kode_alat FROM talat ORDER BY id_alat DESC LIMIT 1");
                    $data = $query->fetch_assoc();

                    $lastKode = $data['kode_alat'] ?? 'ALT-000';

                    // Ambil angka dari kode terakhir
                    $angka = (int) substr($lastKode, 4);
                    $angka++;

                    // Buat kode baru
                    $kode = 'ALT-' . str_pad($angka, 3, '0', STR_PAD_LEFT);
                    $id_kat = $_POST['id_kategori'];
                    $id_lok = $_POST['id_lokasi'];
                    $stok_total = (int) $_POST['stok'];

                    $stok_tersedia = $stok_total;
                    $stok_perbaikan = 0;
                    $stok_rusak = 0;
                    $tgl_masuk = date('Y-m-d');

                    $cek = $conn->query("SELECT * FROM talat WHERE nama_alat='$nama'");
                    if ($cek->num_rows > 0) {
                        echo "<div class='alert alert-danger'>❌ Alat sudah ada di gudang lain!</div>";
                        return;
                    }

                    if ($nama == null && $kode == null && $id_kat == null && $id_lok == null &&  $tgl_masuk == null) {
                        ?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            Data Alat Tidak Boleh Kosong!
                            <button type="button" class="btn-close" data-bs-dismis="alert" aria-label="Close"></button>
                        </div>
                        <?php
                    } else {
                        $conn->query("INSERT INTO talat (nama_alat, kode_alat, id_kategori, id_lokasi, stok, stok_tersedia, stok_perbaikan, stok_rusak, tgl_masuk) VALUES ('$nama','$kode','$id_kat','$id_lok','$stok_total','$stok_tersedia','$stok_perbaikan','$stok_rusak','$tgl_masuk')");
                        ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Data Alat Berhasil Disimpan!
                            <button type="button" class="btn-close" data-bs-dismis="alert" aria-label="Close"></button>
                        </div>
                        <?php
                    }
                }

                

                // UPDATE
                if (isset($_POST['update'])) {

                    $id_alat = $_POST['id_alat'];
                    $nama = $_POST['nama_alat'];
                    $kode = $_POST['kode_alat'];
                    $id_kat = $_POST['id_kategori'];
                    $id_lok = $_POST['id_lokasi'];
                    $stok_tersedia = (int) $_POST['stok_tersedia'];
                    $stok_perbaikan = (int) $_POST['stok_perbaikan'];
                    $stok_rusak = (int) $_POST['stok_rusak'];

                    $total = $stok_tersedia + $stok_perbaikan + $stok_rusak;
                    $tgl_masuk = $_POST['tgl_masuk'] ?? date('Y-m-d');

                    if ($id_alat == "") {
                        echo "ID kosong!";
                    }else{
                        $sql = "UPDATE talat SET nama_alat='$nama', kode_alat='$kode', id_kategori='$id_kat', id_lokasi='$id_lok', stok='$total', stok_tersedia='$stok_tersedia', stok_perbaikan='$stok_perbaikan', stok_rusak='$stok_rusak', tgl_masuk='$tgl_masuk' WHERE id_alat='$id_alat'"; $hasilupdate = $conn->query($sql);
                        if ($hasilupdate) {
                        ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Data Alat Berhasil Diperbarui!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-Label="Close"></button>
                        </div>
                        
                        <?php
                        }
                    }
                    }

                if (isset($_POST['delete'])) {
                $id_alt = $_POST['id_alat'];

                if ($id_alt != null) { 
                $sql = "DELETE FROM talat WHERE id_alat='$id_alt'";
                    $hasilDelete = $conn->query($sql);

                    if ($hasilDelete) {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                Data Alat Berhasil Dihapus!
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>';
                    } else {
                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                Data Gagal Dihapus!
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>';
                    }
                }
                }
                ?>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title fw-bold style= #1C626E;"></h5>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAlat">
                        + Tambah Data Alat
                    </button>
                </div>

                <form method="POST">
                    <form action="">
                        <div class="modal fade" id="modalAlat" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content" style="border-radius:15px; ">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Tambah Data Alat</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <form method="POST">
                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="nama">Nama Alat</label>
                                            </div>
                                            <div class="">
                                                <input type="text" name="nama_alat" id="nama_alat" class="form-control"
                                                    placeholder="Masukkan Nama Alat...">
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="kode">Kode Alat</label>
                                            </div>
                                            <div class="">
                                                <input type="text" name="kode_alat" id="kode_alat" class="form-control" value="otomatis"readonly>
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="kategori">Kategori Alat</label>
                                            </div>
                                            <div class="">
                                                <select name="id_kategori" class="form-control">
                                                    <option value="">Pilih Kategori</option>
                                                    <?php
                                                    $tkategori = $conn->query("SELECT * FROM tkategori");
                                                    foreach ($tkategori as $k) {
                                                        echo "<option value='$k[id_kategori]'>$k[nama_kategori]</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="lokasi">Lokasi Alat</label>
                                            </div>
                                            <div class="">
                                                <select name="id_lokasi" class="form-control">
                                                    <option value="">Pilih Lokasi</option>
                                                    <?php
                                                    $tlokasi = $conn->query("SELECT * FROM tlokasi");
                                                    foreach ($tlokasi as $l) {
                                                        echo "<option value='$l[id_lokasi]'>$l[nama_lokasi]</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="kode">Stok</label>
                                            </div>
                                            <div class="">
                                                <input type="number" name="stok" id="stok" class="form-control" placeholder="Masukkan Stok Alat....">
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div>
                                                <label for="tgl_masuk">Tanggal Masuk</label>
                                            </div>
                                            <div>
                                                <input type="date" name="tgl_masuk" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-4 px-4">
                                            <div class="text-center">
                                                <div class="">
                                                    <button type="submit" name="submit" id="submit" value="submit"
                                                        class="btn btn-primary">Submit</button>
                                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4" style="padding:25px;">
                            <div class="card-body">
                               <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h4 class="mb-0">Data Alat</h4>
                                    </div>
                                </div>
                                
                                <p><!-- Table with stripped rows -->
                                <table class="table table-hover ">
                                    <div class="row mb-3 justify-content-end">
                                        <div class="col-sm-4">
                                            <input type="text" id="search" placeholder="Search..." class="form-control">
                                        </div>
                                    </div>
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Nama </th>
                                            <th scope="col">Kode </th>
                                            <th scope="col">Stok </th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $alat = $conn->query("SELECT talat.*,tkategori.nama_kategori,tlokasi.nama_lokasi FROM talat JOIN tkategori ON tkategori.id_kategori = talat.id_kategori JOIN tlokasi ON tlokasi.id_lokasi = talat.id_lokasi  ORDER BY talat.id_alat ASC");
                                        $no = 1;
                                        foreach ($alat as $a) {
                                            ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $a['nama_alat'] ?></td>
                                                <td><?= $a['kode_alat'] ?></td>
                                                <td>
                                                    <?= $a['stok'] ?><br>
                                                    <span class="badge bg-success">T:<?= $a['stok_tersedia'] ?></span>
                                                    <span class="badge bg-warning text-dark">P:<?= $a['stok_perbaikan'] ?></span>
                                                    <span class="badge bg-danger">R:<?= $a['stok_rusak'] ?></span>
                                                </td>

                                                <td>
                                                    <form method="POST" class="d-inline">
                                                    <input type="hidden" name="id_alat" value="<?= $a['id_alat'] ?>">
                                                    <button name="perbaikan" class="btn btn-sm btn-outline-warning" title="Perbaikan">🔧</button>
                                                    </form>

                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="id_alat" value="<?= $a['id_alat'] ?>">
                                                    <button name="rusak" class="btn btn-sm btn-outline-danger" title="Rusak">💥</button>
                                                </form>

                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="id_alat" value="<?= $a['id_alat'] ?>">
                                                    <button name="selesai" class="btn btn-sm btn-outline-success" title="Selesai">✅</button>
                                                </form>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-info"
                                                    data-bs-toggle="modal" data-bs-target="#detail<?= $a['id_alat'] ?>">
                                                    <i class="bi bi-eye"></i>
                                                    </button>
                                                    <div class="modal fade" id="detail<?= $a['id_alat'] ?>" tabindex="-1">
                                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                                    <div class="modal-content">

                                                        <div class="modal-header bg-info text-white">
                                                            <h5 class="modal-title">Detail Alat</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">

                                                            <p><b>ID:</b> <?= $a['id_alat'] ?></p>
                                                            <p><b>Nama:</b> <?= $a['nama_alat'] ?></p>
                                                            <p><b>Kode:</b> <?= $a['kode_alat'] ?></p>
                                                            <p><b>Kategori:</b> <?= $a['nama_kategori'] ?></p>
                                                            <p><b>Lokasi:</b> <?= $a['nama_lokasi'] ?></p>

                                                            <hr>

                                                            <p><b>Stok Total:</b> <?= $a['stok'] ?></p>
                                                            <p>
                                                                <span class="badge bg-success">Tersedia: <?= $a['stok_tersedia'] ?></span>
                                                                <span class="badge bg-warning text-dark">Perbaikan: <?= $a['stok_perbaikan'] ?></span>
                                                                <span class="badge bg-danger">Rusak: <?= $a['stok_rusak'] ?></span>
                                                            </p>

                                                            <p><b>Tanggal Masuk:</b> <?= date('d-m-Y', strtotime($a['tgl_masuk'])) ?></p>

                                                        </div>

                                                        <div class="modal-footer">
                                                            <!-- BUTTON EDIT -->
                                                            <button class="btn btn-warning"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#edit<?= $a['id_alat'] ?>"
                                                                data-bs-dismiss="modal">
                                                                ✏️ Edit
                                                            </button>

                                                            <!-- BUTTON DELETE -->
                                                            <button class="btn btn-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#delete<?= $a['id_alat'] ?>"
                                                                data-bs-dismiss="modal">
                                                                🗑️ Hapus
                                                            </button>

                                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        </div>

                                                    </div>
                                                </div>
                                                </div>
                                                
                                                    <!--Vertically centered Modal Edit-->
                                                    <div class="modal fade" id="edit<?= $a['id_alat'] ?>" tabindex="-1">
                                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-warning">
                                                                    <h5 class="modal-title">Edit Data</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <!-- Horizontal Form -->

                                                                    <form method="post">
                                                                        <div class="row mb-3">
                                                                            <label for="id_alat"
                                                                                class="col-sm-2 col-form-label">ID</label>
                                                                            <div class="col-sm-10">
                                                                                <input type="number" class="form-control"
                                                                                    id="id_alat" name="id_alat"
                                                                                    value="<?= $a['id_alat'] ?>" readonly>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="nama"
                                                                                class="col-sm-2 col-form-label">Nama
                                                                                Alat</label>
                                                                            <div class="col-sm-10">
                                                                                <!-- untuk back end-->
                                                                                <input type="text" class="form-control"
                                                                                    id="nama_alat" name="nama_alat"
                                                                                    placeholder="Masukkan Nama Alat...."
                                                                                    value="<?= $a['nama_alat'] ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="kode_alat"
                                                                                class="col-sm-2 col-form-label">Kode
                                                                                Alat</label>
                                                                            <div class="col-sm-10">
                                                                                <input type="text" class="form-control"
                                                                                    id="kode_alat" name="kode_alat"
                                                                                    placeholder="Masukkan Kode Alat..."
                                                                                    value="<?= $a['kode_alat'] ?>" readonly>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="kategori"
                                                                                class="col-sm-2 col-form-label">Kategori</label>
                                                                            <div class="col-sm-10">
                                                                                <select class="form-control" id="id_kategori" name="id_kategori">
                                                                                    <option value="">-- Pilih Kategori --</option>
                                                                                    <?php
                                                                                    $query = mysqli_query($conn, "SELECT * FROM tkategori");
                                                                                    while ($kat = mysqli_fetch_array($query)) {
                                                                                        ?>
                                                                                        <option value="<?= $kat['id_kategori'] ?>"
                                                                                            <?php if ($kat['id_kategori'] == $a['id_kategori']) echo "selected"; ?>> 
                                                                                            <?= $kat['nama_kategori'] ?>
                                                                                        </option>
                                                                                    <?php } ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="kategori"
                                                                                class="col-sm-2 col-form-label">Lokasi</label>
                                                                            <div class="col-sm-10">
                                                                                <select class="form-control" id="id_lokasi" name="id_lokasi">
                                                                                    <option value="">-- Pilih Lokasi --</option>
                                                                                    <?php
                                                                                    $query = mysqli_query($conn, "SELECT * FROM tlokasi");
                                                                                    while ($lok = mysqli_fetch_array($query)) {
                                                                                        ?>
                                                                                        <option value="<?= $lok['id_lokasi'] ?>"
                                                                                            <?php if ($lok['id_lokasi'] == $a['id_lokasi']) echo "selected"; ?>> 
                                                                                            <?= $lok['nama_lokasi'] ?>
                                                                                        </option>
                                                                                    <?php } ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                       
                                                                        <div class="row mb-3">
                                                                            <label for="stok_total"
                                                                                class="col-sm-2 col-form-label">Stok
                                                                                </label>
                                                                            <div class="col-sm-10">
                                                                                <input type="number" class="form-control"
                                                                                    id="stok_total" name="stok_total" value="<?= $a['stok'] ?>">
                                                                            </div>
                                                                        </div>

                                                                        <div class="row mb-3">
                                                                            <label for="stok_tersedia"
                                                                                class="col-sm-2 col-form-label">Tersedia
                                                                                </label>
                                                                            <div class="col-sm-10">
                                                                                <input type="number" class="form-control"
                                                                                    id="stok_tersedia" name="stok_tersedia" value="<?= $a['stok_tersedia'] ?>">
                                                                            </div>
                                                                        </div>

                                                                        <div class="row mb-3">
                                                                            <label for="stok_perbaikan"
                                                                                class="col-sm-2 col-form-label">Perbaikan
                                                                                </label>
                                                                            <div class="col-sm-10">
                                                                                <input type="number" class="form-control"
                                                                                    id="stok_perbaikan" name="stok_perbaikan" value="<?= $a['stok_perbaikan'] ?>">
                                                                            </div>
                                                                        </div>

                                                                        <div class="row mb-3">
                                                                            <label for="stok_rusak"
                                                                                class="col-sm-2 col-form-label">Rusak
                                                                                </label>
                                                                            <div class="col-sm-10">
                                                                                <input type="number" class="form-control"
                                                                                    id="stok_rusak" name="stok_rusak" value="<?= $a['stok_rusak'] ?>">
                                                                            </div>
                                                                        </div>

                                                                        <div class="row mb-3">
                                                                            <label for="tgl_masuk"
                                                                                class="col-sm-2 col-form-label">Tanggal
                                                                                Masuk</label>
                                                                            <div class="col-sm-10">
                                                                                <!-- untuk back end-->
                                                                                <input type="text" class="form-control"
                                                                                    id="tgl_masuk" name="tgl_masuk" value="<?= date('d-m-Y', strtotime($a['tgl_masuk'])) ?>" readonly>
                                                                            </div>
                                                                        </div>
                                                                    
                                                                        <div class="text-center mb-3 mt-2">
                                                                            <button type="submit" name="update" id="update"
                                                                                value="update"
                                                                                class="btn btn-primary">Submit</button>
                                                                            <button type="reset"
                                                                                class="btn btn-secondary">Reset</button>
                                                                            <a href="#" class="btn btn-danger"
                                                                                data-bs-dismiss="modal">❌ Tutup</a>
                                                                        </div>
                                                                    </form><!-- End Horizontal Form -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div><!-- End Vertically centered Modal-->

                                                    <!--Vertically centered Modal Edit-->
                                                    <div class="modal fade" id="delete<?= $a['id_alat'] ?>"
                                                        tabindex="-1">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-danger">
                                                                    <h5 class="modal-title">Hapus Data</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body text-center">
                                                                    <p style="font-size: 100px;">
                                                                        <i
                                                                            class="bi bi-exclamation-triangle-fill text-danger"></i>
                                                                    </p>
                                                                    <h5>Apakah Anda Yakin?</h5>
                                                                    <p>Data <b><?= $a['nama_alat'] ?></b> yang akan dihapus,
                                                                        tidak dapat dikembalikan!</p>

                                                                    <div class="modal-footer justify-content-center">
                                                                        <form method="POST">
                                                                            <input type="hidden" name="id_alat" id="id_alat"
                                                                                value="<?= $a['id_alat'] ?>">
                                                                            <a href="#" class="btn btn-secondary"
                                                                                data-bs-dismiss="modal">❌ Tutup</a>
                                                                            <button type="submit" name="delete" id="delete"
                                                                                value="delete" class="btn btn-danger">🗑️
                                                                                Ya, Hapus!</button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div><!-- End Vertically centered Modal-->
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                        <?php
                                        ?>
                                        <script>
                                            document.getElementById("search").addEventListener("keyup", function () {
                                                let value = this.value.toLowerCase();
                                                let rows = document.querySelectorAll("tbody tr");

                                                rows.forEach(row => {
                                                row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
                                                });
                                                $(document).ready(function () {
                                                    $('.datatable').DataTable({
                                                        paging: false, // matiin jumlah entries
                                                        info: false    // matiin "showing x to x"
                                                    });
                                                });
                                             });
                                        </script>

                                        <script>
                                        document.addEventListener("hidden.bs.modal", function () {
                                            setTimeout(() => {
                                                if (document.querySelectorAll('.modal.show').length === 0) {

                                                    // Hapus semua backdrop
                                                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

                                                    // Reset body
                                                    document.body.classList.remove('modal-open');
                                                    document.body.style.overflow = 'auto';
                                                    document.body.style.paddingRight = '0px';
                                                }
                                            }, 200);
                                        });
                                        </script>
                                    </tbody>
                                </table>
                                </p>
                            </div>
                    </form>

            </div>

        </div>
        </form>
    </section>
</main>