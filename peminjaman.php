<?php
include("header.php");
?>


<style>
    .modal-body label {
        font-weight: 600;
        color: #2F6F6D;
        margin-bottom: 5px;
    }

    .modal-body {
        max-height: 75vh;
        overflow-y: auto;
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
                if (isset($_POST['kembalikan'])) {

                    $id = $_POST['id_peminjaman'];
                    $today = date('Y-m-d');

                    // ambil data dulu
                    $data = $conn->query("SELECT * FROM tpeminjaman WHERE id_peminjaman='$id'")->fetch_assoc();

                    // balikin stok
                    if ($data['status'] == 'dipinjam') {
                        $conn->query("UPDATE talat SET stok_tersedia = stok_tersedia + {$data['qty']} WHERE id_alat='{$data['id_alat']}'");
                    }

                    // update status + tanggal kembali
                    $conn->query("UPDATE tpeminjaman SET status='dikembalikan', tgl_kembali='$today' WHERE id_peminjaman='$id'");

                    echo "<div class='alert alert-success'>✅ Alat berhasil dikembalikan!</div>";

                }


                if (isset($_POST['submit'])) {

                    $npj = $_POST['id_peminjam'];
                    $np = $_POST['id_petugas'] ?? null;
                    $lok = $_POST['id_lokasi'];
                    $al = $_POST['id_alat'];
                    $qty = $_POST['qty'];
                    $tglP = date('Y-m-d');
                    $batas = date('Y-m-d', strtotime($tglP . ' +7 days'));
                    $tglK = $_POST['tgl_kembali'] ?? null;
                    $sta = $_POST['status'];


                    $cekStok = $conn->query("SELECT stok_tersedia FROM talat WHERE id_alat='$al'")->fetch_assoc();

                    if ($cekStok['stok_tersedia'] < $qty) {
                        echo "<div class='alert alert-danger'>❌ Stok tidak cukup!</div>";
                        return;
                    }
                    // CEK apakah peminjam masih punya alat yang belum dikembalikan
                    $cek = $conn->query("SELECT * FROM tpeminjaman WHERE id_peminjam='$npj' AND status='dipinjam'");

                    if ($cek->num_rows > 0) {
                        echo "<div class='alert alert-danger'>❌ Peminjam masih memiliki alat yang belum dikembalikan!</div>";
                        return;
                    }

                    if ($qty <= 0) {
                        echo "<div class='alert alert-danger'>❌ Qty harus lebih dari 0!</div>";
                        return;
                    }

                    if (empty($sta)) {
                        echo "<div class='alert alert-danger'>❌ Status wajib dipilih!</div>";
                        return;
                    }

                    if ($sta == 'dipinjam') {
                        $tglK = NULL;
                    }

                    if ($sta == 'dikembalikan' && empty($tglK)) {
                        echo "<div class='alert alert-danger'>
                                    ❌ Tanggal kembali wajib diisi!
                                </div>";
                        return;
                    }

                    if ($npj == null && $np == null && $lok == null && $al == null && $qty == null && $tglP == null && $tglK == null && $sta == null) {
                        ?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            Data Peminjaman Tidak Boleh Kosong!
                            <button type="button" class="btn-close" data-bs-dismis="alert" aria-label="Close"></button>
                        </div>
                        <?php

                    } else {
                        $insert = $conn->query("INSERT INTO tpeminjaman (id_peminjam, id_petugas, id_lokasi, id_alat, qty, tgl_pinjam, tgl_kembali, status, batas_kembali) VALUES ('$npj', '$np', '$lok', '$al', '$qty', '$tglP', " . ($tglK ? "'$tglK'" : "NULL") . ", '$sta', '$batas')");

                        if ($insert) {

                            if ($sta == 'dipinjam') {
                                $update = $conn->query("UPDATE talat SET stok_tersedia = stok_tersedia - $qty WHERE id_alat='$al'");

                                if (!$update) {
                                    echo "ERROR UPDATE: " . $conn->error;
                                }
                            }

                        } else {
                            echo "ERROR INSERT: " . $conn->error;
                        }

                        ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Data Peminjaman Berhasil Disimpan!
                            <button type="button" class="btn-close" data-bs-dismis="alert" aria-label="Close"></button>
                        </div>

                        <?php
                    }
                }

                // UPDATE
                if (isset($_POST['update'])) {

                    $id_peminjaman = $_POST['id_peminjaman'];
                    $npj = $_POST['id_peminjam'];
                    $np = $_POST['id_petugas'];
                    $lok = $_POST['id_lokasi'];
                    $al = $_POST['id_alat'];
                    $qty = $_POST['qty'];
                    $tglP = $_POST['tgl_pinjam'];
                    $tglK = $_POST['tgl_kembali'];
                    $sta = $_POST['status'];

                    if ($sta == 'dikembalikan' && $tglK == '') {
                        echo "<div class='alert alert-danger'>
                                    ❌ Tanggal kembali WAJIB diisi kalau status dikembalikan!
                                </div>";
                    } else {

                        // ambil data lama
                        $old = $conn->query("SELECT * FROM tpeminjaman WHERE id_peminjaman='$id_peminjaman'")->fetch_assoc();

                        $status_lama = $old['status'];
                        $alat_lama = $old['id_alat'];
                        $qty_lama = $old['qty'];

                        // logika stok
                        if ($status_lama != $sta) {

                            // kembalikan stok lama dulu
                            $conn->query("UPDATE talat SET stok_tersedia = stok_tersedia + $qty_lama WHERE id_alat='$alat_lama'");

                            // kurangi stok baru
                            if ($sta == 'dipinjam') {
                                $update = $conn->query("UPDATE talat SET stok_tersedia = stok_tersedia - $qty WHERE id_alat='$al'");

                                if (!$update) {
                                    echo "ERROR: " . $conn->error;
                                }
                            }
                        }

                        if ($sta == 'dipinjam') {
                            $tglK = NULL;
                        }

                        if ($sta == 'dikembalikan' && empty($tglK)) {
                            echo "<div class='alert alert-danger'>
                                        ❌ Tanggal kembali wajib diisi!
                                    </div>";
                            return;
                        }

                        // update data
                        $sql = "UPDATE tpeminjaman SET id_peminjam='$npj', id_petugas='$np', id_alat='$al', qty='$qty', tgl_pinjam='$tglP', tgl_kembali='$tglK', status='$sta' WHERE id_peminjaman='$id_peminjaman'";
                        $hasilupdate = $conn->query($sql);

                        if ($hasilupdate) {
                            echo "<div class='alert alert-success'>
                                        ✅ Data berhasil diupdate!
                                    </div>";
                        }
                    }
                }


                if (isset($_POST['delete'])) {
                    $id_peminjaman = $_POST['id_peminjaman'];
                    // mengambil data lama
                    $data = $conn->query("SELECT * FROM tpeminjaman WHERE id_peminjaman='$id_peminjaman'")->fetch_assoc();

                    // kalau masih dipinjam → balikin stok
                    if ($data['status'] == 'dipinjam') {
                        $conn->query("UPDATE talat SET stok_tersedia = stok_tersedia + {$data['qty']} WHERE id_alat='{$data['id_alat']}'");
                    }
                    $conn->query("DELETE FROM tpeminjaman WHERE id_peminjaman='$id_peminjaman'");
                    echo "<div class='alert alert-success'>Data berhasil dihapus & stok dikembalikan</div>";
                }
                ?>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title fw-bold" style="color:#2F6F6D;"></h5>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalPeminjaman">
                        + Tambah Data Peminjaman
                    </button>
                </div>

                <form method="POST">
                    <div class="modal fade" id="modalPeminjaman" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content" style="border-radius:15px; ">

                                <div class="modal-header mb-2">
                                    <h5 class="modal-title">Tambah Data Peminjaman</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <form method="POST">
                                    <div class="row mb-3 px-4">
                                        <div class="">
                                            <label class="form-label">Peminjam</label>
                                        </div>
                                        <div class="col-7">
                                            <select name="id_peminjam" class="form-select" required>
                                                <option value="">-- Pilih Peminjam --</option>
                                                <?php
                                                $peminjam = mysqli_query($conn, "SELECT * FROM tpeminjam");
                                                while ($pm = mysqli_fetch_assoc($peminjam)) {
                                                    echo "<option value='{$pm['id_peminjam']}'>{$pm['nama_peminjam']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3 px-4">
                                        <div>
                                            <label class="form-label">Petugas</label>
                                            <?php
                                            $id_petugas = $_SESSION['id'];

                                            $petugas = mysqli_query($conn, "SELECT nama FROM users WHERE id='$id_petugas'");
                                            $pt = mysqli_fetch_assoc($petugas);
                                            ?>
                                            <input type="text" class="form-control" value="<?= $pt['nama'] ?>" readonly>
                                            <input type="hidden" name="id_petugas" value="<?= $id_petugas ?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3 px-4">
                                        <div class="">
                                            <label class="form-label">Lokasi</label>
                                            <div class="col-7">
                                                <select name="id_lokasi" id="id_lokasi" class="form-select">
                                                    <option value="">-- Pilih Gudang --</option>

                                                    <?php
                                                    $lokasi = $conn->query("SELECT * FROM tlokasi");
                                                    foreach ($lokasi as $l) {
                                                        $selected = (isset($_GET['id_lokasi']) && $_GET['id_lokasi'] == $l['id_lokasi']) ? 'selected' : '';
                                                        echo "<option value='$l[id_lokasi]' $selected>$l[nama_lokasi]</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3 px-4">
                                        <div class="">
                                            <label class="form-label">Alat</label>
                                            <div class="col-7">
                                                <select name="id_alat" id="id_alat" class="form-select" required>
                                                    <option value="">-- Pilih Alat --</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3 px-4">
                                        <label class="form-label">QTY</label>
                                        <div class="col-7">
                                            <input type="number" name="qty" id="qty" class="form-control"
                                                placeholder="Masukkan Qty...">
                                        </div>
                                    </div>

                                    <!-- TANGGAL PINJAM -->
                                    <div class="row mb-3 px-4">
                                        <div class="">
                                            <label class="form-label">Tanggal Pinjam</label>
                                            <input type="date" name="tgl_pinjam" class="form-control"
                                                value="<?= date('Y-m-d') ?>" readonly>
                                        </div>
                                    </div>

                                    <!-- BATAS KEMBALI -->
                                    <div class="row mb-3 px-4">
                                        <div class="">
                                            <label class="form-label">Batas Kembali</label>
                                            <input type="date" name="batas_kembali" class="form-control"
                                                value="<?= date('Y-m-d', strtotime('+7 days')) ?>" readonly>
                                        </div>
                                    </div>

                                    <!-- TANGGAL KEMBALI -->
                                    <div class="row mb-3 px-4">
                                        <div class="">
                                            <label class="form-label">Tanggal Kembali</label>
                                            <input type="date" name="tgl_kembali" class="form-control">
                                        </div>
                                    </div>

                                    <!-- STATUS -->
                                    <div class="row mb-3 px-4">
                                        <div class="row mb-2">
                                            <div class="row-5">
                                                <label class="form-label">Status</label>
                                                <div class="col-7">
                                                    <select name="status" class="form-select">
                                                        <option value="">-- Pilih Status --</option>
                                                        <option value="dipinjam">dipinjam</option>
                                                        <option value="dikembalikan">dikembalikan</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-4 px-4 mt-4">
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

                    <div class="card shadow-sm p-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h4 class="mb-0">Data Peminjaman</h4>
                                </div>
                            </div>
                            <table class="table table-hover ">
                                <div class="row mb-3 justify-content-end">
                                    <div class="col-sm-4">
                                        <input type="text" id="search" placeholder="Search..." class="form-control">
                                    </div>
                                </div>
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Peminjam</th>
                                        <th scope="col">Alat</th>
                                        <th scope="col">Qty</th>
                                        <th scope="col">TglPinjam</th>
                                        <th scope="col">BatasKembali</th>
                                        <th scope="col">TglKembali</th>
                                        <th scope="col">Denda</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $peminjaman = $conn->query("SELECT tpeminjaman.*, tpeminjam.nama_peminjam, users.nama, talat.nama_alat, tlokasi.nama_lokasi FROM tpeminjaman JOIN tpeminjam ON tpeminjam.id_peminjam = tpeminjaman.id_peminjam JOIN users ON users.id = tpeminjaman.id_petugas JOIN talat ON talat.id_alat = tpeminjaman.id_alat JOIN tlokasi ON tlokasi.id_lokasi = tpeminjaman.id_lokasi ORDER BY tpeminjaman.id_peminjaman ASC");
                                    $no = 1;
                                    foreach ($peminjaman as $pm) {

                                        if (isset($_GET['id_lokasi']) && $_GET['id_lokasi'] != '') {
                                            $id_lokasi = $_GET['id_lokasi'];

                                            $alat = $conn->query("
                                                SELECT talat.*, tkategori.nama_kategori 
                                                FROM talat 
                                                JOIN tkategori ON tkategori.id_kategori = talat.id_kategori 
                                                WHERE talat.id_lokasi = '$id_lokasi'
                                                ORDER BY talat.id_alat DESC
                                            ");
                                        } else {
                                            $alat = $conn->query("
                                                SELECT talat.*, tkategori.nama_kategori 
                                                FROM talat 
                                                JOIN tkategori ON tkategori.id_kategori = talat.id_kategori 
                                                ORDER BY talat.id_alat DESC
                                            ");
                                        }

                                        ?>
                                        <?php
                                        // tentukan tanggal pembanding
                                        date_default_timezone_set('Asia/Jakarta');

                                        $today = strtotime(date('Y-m-d'));
                                        $batas = strtotime($pm['batas_kembali']);

                                        // tentukan tanggal cek
                                        if ($pm['status'] == 'dikembalikan' && !empty($pm['tgl_kembali'])) {
                                            $tgl_cek = strtotime($pm['tgl_kembali']);
                                        } else {
                                            $tgl_cek = $today;
                                        }

                                        // HITUNG DENDA
                                        $denda = 0;
                                        if ($tgl_cek > $batas) {
                                            $telat = floor(($tgl_cek - $batas) / 86400);
                                            $denda = $telat * 1000;
                                        }

                                        // WARNA BADGE
                                        if ($tgl_cek > $batas) {
                                            $warna = "danger"; // MERAH (TELAT)
                                        } elseif ($tgl_cek == $batas) {
                                            $warna = "warning"; // KUNING
                                        } else {
                                            $warna = "success"; // HIJAU
                                        }
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $pm['nama_peminjam'] ?></td>
                                            <td><?= $pm['nama_alat'] ?></td>
                                            <td><?= $pm['qty'] ?></td>
                                            <td><?= date('Y-m-d', strtotime($pm['tgl_pinjam'])) ?></td>
                                            <?php
                                            $batas = strtotime($pm['batas_kembali']);
                                            $today = strtotime(date('Y-m-d'));

                                            $tgl_cek = ($pm['status'] == 'dikembalikan' && !empty($pm['tgl_kembali']))
                                                ? strtotime($pm['tgl_kembali'])
                                                : strtotime(date('Y-m-d'));


                                            ?>

                                            <td>
                                                <span class="badge bg-<?= $warna ?>">
                                                    <?= date('d-m-Y', $batas) ?>
                                                </span>
                                            </td>
                                            <td><?= $pm['tgl_kembali'] ? date('d-m-Y', strtotime($pm['tgl_kembali'])) : '-' ?>
                                            </td>
                                            <td>
                                                <?php if ($denda > 0) { ?>
                                                    <span class="badge bg-danger">
                                                        Rp <?= number_format($denda) ?>
                                                    </span>
                                                <?php } else { ?>
                                                    <span class="badge bg-success">
                                                        Rp 0
                                                    </span>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-<?= $pm['status'] == 'dipinjam' ? 'warning' : 'success' ?>">
                                                    <?= $pm['status'] ?>
                                                </span>
                                            </td>


                                            <td>
                                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                    data-bs-target="#detail<?= $pm['id_peminjaman'] ?>">
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#edit<?= $pm['id_peminjaman'] ?>">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </td>

                                            <div class="modal fade" id="detail<?= $pm['id_peminjaman'] ?>" tabindex="-1">
                                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                                    <div class="modal-content">

                                                        <div class="modal-header bg-info text-white">
                                                            <h5 class="modal-title">Detail Peminjaman</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">

                                                            <p><b>ID:</b> <?= $pm['id_peminjam'] ?></p>
                                                            <p><b>Nama Peminjam:</b> <?= $pm['nama_peminjam'] ?></p>
                                                            <p><b>Nama Petugas:</b> <?= $pm['nama'] ?></p>
                                                            <p><b>Lokasi:</b> <?= $pm['nama_lokasi'] ?></p>
                                                            <p><b>Nama Alat:</b> <?= $pm['nama_alat'] ?></p>
                                                            <p><b>QTY:</b> <?= $pm['qty'] ?></p>
                                                            <p><b>TglPinjam:</b>
                                                                <?= date('d-m-Y', strtotime($pm['tgl_pinjam'])) ?></p>
                                                            <p><b>BatasKembali:</b> <?= $pm['batas_kembali'] ?></p>
                                                            <p><b>TglKembali:</b> <?= $pm['tgl_kembali'] ?></p>
                                                            <p><b>Denda:</b> <?= $denda ?></p>

                                                            <hr>

                                                        </div>
                                                        <div class="d-flex justify-content-end align-items-center gap-2 mt-2 mb-3"
                                                            style="margin-right: 1cm;">
                                                            <form method="POST">
                                                                <input type="hidden" name="id_peminjaman"
                                                                    value="<?= $pm['id_peminjaman'] ?>">
                                                                <button type="submit" name="kembalikan"
                                                                    class="btn btn-sm btn-success">
                                                                    <i class="bi bi-check-lg"></i> Peminjaman Selesai
                                                                </button>
                                                            </form>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">
                                                                Tutup
                                                            </button>
                                                        </div>
                                                        <td>
                                                            <!--Vertically centered Modal Edit-->
                                                            <div class="modal fade" id="edit<?= $pm['id_peminjaman'] ?>"
                                                                tabindex="-1">
                                                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bg-warning">
                                                                            <h5 class="modal-title">Edit Data Peminjaman
                                                                            </h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <!-- Horizontal Form -->

                                                                            <form method="post">
                                                                                <div class="row mb-3">
                                                                                    <label for="id_peminjaman"
                                                                                        class="col-sm-2 col-form-label">ID</label>
                                                                                    <div class="col-sm-10">
                                                                                        <input type="number"
                                                                                            class="form-control"
                                                                                            id="id_peminjaman"
                                                                                            name="id_peminjaman"
                                                                                            value="<?= $pm['id_peminjaman'] ?>"
                                                                                            readonly>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row mb-3">
                                                                                    <label
                                                                                        class="col-sm-2 col-form-label">Peminjam</label>
                                                                                    <div class="col-sm-10">
                                                                                        <select name="id_peminjam"
                                                                                            class="form-control">
                                                                                            <?php
                                                                                            $peminjam = mysqli_query($conn, "SELECT * FROM tpeminjam");
                                                                                            while ($pj = mysqli_fetch_assoc($peminjam)) {
                                                                                                ?>
                                                                                                <option
                                                                                                    value="<?= $pj['id_peminjam'] ?>"
                                                                                                    <?= $pj['id_peminjam'] == $pm['id_peminjam'] ? 'selected' : '' ?>>
                                                                                                    <?= $pj['nama_peminjam'] ?>
                                                                                                </option>
                                                                                            <?php } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row mb-3">
                                                                                    <label for="petugas"
                                                                                        class="col-sm-2 col-form-label">Petugas</label>
                                                                                    <div class="col-sm-10">
                                                                                        <select name="id_petugas"
                                                                                            class="form-control">
                                                                                            <?php
                                                                                            $petugas = mysqli_query($conn, "SELECT users.id, users.nama FROM users  JOIN role ON users.role_id = role.id WHERE role.nama_role = 'petugas'");
                                                                                            while ($pt = mysqli_fetch_assoc($petugas)) {
                                                                                                ?>
                                                                                                <option value="<?= $pt['id'] ?>"
                                                                                                    <?= $pt['id'] == $pm['id_petugas'] ? 'selected' : '' ?>>
                                                                                                    <?= $pt['nama'] ?>
                                                                                                </option>
                                                                                            <?php } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row mb-3">
                                                                                    <label
                                                                                        class="col-sm-2 col-form-label">Lokasi</label>
                                                                                    <div class="col-sm-10">
                                                                                        <select name="id_lokasi"
                                                                                            class="form-control">
                                                                                            <?php
                                                                                            $lokasi = mysqli_query($conn, "SELECT * FROM tlokasi");
                                                                                            while ($lok = mysqli_fetch_assoc($lokasi)) {
                                                                                                ?>
                                                                                                <option
                                                                                                    value="<?= $lok['id_lokasi'] ?>"
                                                                                                    <?= $lok['id_lokasi'] == $pm['id_lokasi'] ? 'selected' : '' ?>>
                                                                                                    <?= $lok['nama_lokasi'] ?>
                                                                                                </option>
                                                                                            <?php } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row mb-3">
                                                                                    <label for="alat"
                                                                                        class="col-sm-2 col-form-label">Alat</label>
                                                                                    <div class="col-sm-10">
                                                                                        <select name="id_alat"
                                                                                            class="form-control">
                                                                                            <?php
                                                                                            $alat = mysqli_query($conn, "SELECT * FROM talat");
                                                                                            while ($al = mysqli_fetch_assoc($alat)) {
                                                                                                ?>
                                                                                                <option
                                                                                                    value="<?= $al['id_alat'] ?>"
                                                                                                    <?= $al['id_alat'] == $pm['id_alat'] ? 'selected' : '' ?>>
                                                                                                    <?= $al['nama_alat'] ?>
                                                                                                </option>
                                                                                            <?php } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row mb-3">
                                                                                    <label for="qty"
                                                                                        class="col-sm-2 col-form-label">QTY</label>
                                                                                    <div class="col-sm-10">
                                                                                        <input type="number"
                                                                                            class="form-control" id="qty"
                                                                                            name="qty" min="1"
                                                                                            placeholder="Masukkan Qty..."
                                                                                            value="<?= $pm['qty'] ?>">
                                                                                    </div>
                                                                                </div>

                                                                                <div class="row mb-3 align-items-center">
                                                                                    <label
                                                                                        class="col-sm-3 col-form-label">Tanggal
                                                                                        Pinjam</label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="date" name="tgl_pinjam"
                                                                                            class="form-control" readonly
                                                                                            value="<?= $pm['tgl_pinjam'] ?>">
                                                                                    </div>
                                                                                </div>

                                                                                <div class="row mb-3 align-items-center">
                                                                                    <label
                                                                                        class="col-sm-3 col-form-label">Batas
                                                                                        Kembali</label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="date"
                                                                                            name="batas_kembali"
                                                                                            class="form-control" readonly
                                                                                            value="<?= $pm['batas_kembali'] ?>">
                                                                                    </div>
                                                                                </div>

                                                                                <div class="row mb-3 align-items-center">
                                                                                    <label
                                                                                        class="col-sm-3 col-form-label">Tanggal
                                                                                        Kembali</label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="date"
                                                                                            name="tgl_kembali"
                                                                                            id="tgl_kembali<?= $pm['id_peminjaman'] ?>"
                                                                                            class="form-control" readonly
                                                                                            value="<?= $pm['tgl_kembali'] ?>">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row mb-3">
                                                                                    <label for="status"
                                                                                        class="col-sm-2 col-form-label">Status</label>
                                                                                    <div class="col-sm-5 mb-4">
                                                                                        <select name="status"
                                                                                            class="form-control">
                                                                                            <option value="dipinjam"
                                                                                                <?= $pm['status'] == 'dipinjam' ? 'selected' : '' ?>>
                                                                                                dipinjam</option>
                                                                                            <option value="dikembalikan"
                                                                                                <?= $pm['status'] == 'dikembalikan' ? 'selected' : '' ?>>
                                                                                                dikembalikan</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="text-center">
                                                                                    <button type="submit" name="update"
                                                                                        id="update" value="update"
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
                                                            <div class="modal fade" id="delete<?= $pm['id_peminjaman'] ?>"
                                                                tabindex="-1">
                                                                <div class="modal-dialog modal-dialog-centered">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bg-danger">
                                                                            <h5 class="modal-title">Hapus Data</h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal" aria-label="Close">
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body text-center">
                                                                            <p style="font-size: 100px;">
                                                                                <i
                                                                                    class="bi bi-exclamation-triangle-fill text-danger"></i>
                                                                            </p>
                                                                            <h5>Apakah Anda Yakin?</h5>
                                                                            <p>Data <b><?= $pm['nama_peminjam'] ?></b> yang
                                                                                akan dihapus,
                                                                                tidak dapat dikembalikan!</p>

                                                                            <div
                                                                                class="modal-footer justify-content-center">
                                                                                <form method="POST">
                                                                                    <input type="hidden"
                                                                                        name="id_peminjaman"
                                                                                        id="id_peminjaman"
                                                                                        value="<?= $pm['id_peminjaman'] ?>">
                                                                                    <a href="#" class="btn btn-secondary"
                                                                                        data-bs-dismiss="modal">❌ Tutup</a>
                                                                                    <button type="submit" name="delete"
                                                                                        id="delete" value="delete"
                                                                                        class="btn btn-danger">🗑️
                                                                                        Ya, Hapus!</button>
                                                                                </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div><!-- End Vertically centered Modal-->
                                                        </td>
                                                        </td>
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
                                                        document.addEventListener("DOMContentLoaded", function () {
                                                            document.querySelectorAll('select[name="status"]').forEach(function (select) {
                                                                select.addEventListener('change', function () {
                                                                    let form = this.closest('form');
                                                                    let tglKembali = form.querySelector('input[name="tgl_kembali"]');

                                                                    if (this.value === 'dikembalikan') {
                                                                        tglKembali.removeAttribute('readonly');
                                                                    } else {
                                                                        tglKembali.setAttribute('readonly', true);
                                                                        tglKembali.value = '';
                                                                    }
                                                                });

                                                                select.dispatchEvent(new Event('change'));
                                                            });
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
                                                        });
                                                    </script>
                                                    <script>
                                                        document.getElementById("id_lokasi").addEventListener("change", function () {
                                                            let id_lokasi = this.value;

                                                            fetch("get_alat.php?id_lokasi=" + id_lokasi)
                                                                .then(response => response.text())
                                                                .then(data => {
                                                                    document.getElementById("id_alat").innerHTML = data;
                                                                });
                                                        });
                                                    </script>
                                </tbody>
                            </table>
                        </div>
                    </div>
            </div>
            </form>
    </section>
</main>