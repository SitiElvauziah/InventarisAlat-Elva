<?php
include "header.php";
?>

<main id="main" class="main">

    <!-- FILTER -->
    <form method="GET" class="mb-3">
        <div class="d-flex gap-2">
            <input type="date" name="tgl1" class="form-control" required value="<?= $_GET['tgl1'] ?? '' ?>">
            <input type="date" name="tgl2" class="form-control" required value="<?= $_GET['tgl2'] ?? '' ?>">
            <button class="btn btn-success">Filter</button>
        </div>
    </form>

    <?php
    $where = "";
    $infoTanggal = "Semua Data";

    if (!empty($_GET['tgl1']) && !empty($_GET['tgl2'])) {
        $t1 = $_GET['tgl1'];
        $t2 = $_GET['tgl2'];
        $where = "WHERE tpeminjaman.tgl_pinjam BETWEEN '$t1' AND '$t2'";
        $infoTanggal = "Periode: $t1 s/d $t2";
    }

    $data = $conn->query("
        SELECT 
            tpeminjaman.id_peminjaman,
            tpeminjam.nama_peminjam,
            users.nama AS nama_petugas,
            talat.nama_alat,
            detailpinjam.qty,
            tpeminjaman.tgl_pinjam,
            tpeminjaman.status
        FROM detailpinjam
        JOIN tpeminjaman ON tpeminjaman.id_peminjaman = detailpinjam.id_peminjaman
        JOIN tpeminjam ON tpeminjam.id_peminjam = tpeminjaman.id_peminjam
        JOIN users ON users.id = tpeminjaman.id_petugas
        JOIN talat ON talat.id_alat = detailpinjam.id_alat
        $where
        ORDER BY tpeminjaman.id_peminjaman DESC
    ");

    // HITUNG TOTAL
    $totalData = 0;
    $totalQty = 0;
    ?>

    <!-- CARD -->
    <div class="card shadow">
        <div class="card-body">

            <h4 class="mb-1">📊 Laporan Detail Peminjaman</h4>
            <small class="text-muted"><?= $infoTanggal ?></small>

            <hr>

            <!-- SUMMARY -->
            <div class="mb-3">
                <span class="badge bg-primary">Total Data: <?= $data->num_rows ?></span>
            </div>

            <table class="table table-bordered table-hover">
                <thead class="table-success text-center">
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Peminjam</th>
                        <th>Petugas</th>
                        <th>Alat</th>
                        <th>Qty</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                <?php 
                if ($data->num_rows > 0) {
                    $no = 1;
                    foreach ($data as $d) { 
                        $totalData++;
                        $totalQty += $d['qty'];
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center">
                            <span class="badge bg-info">#<?= $d['id_peminjaman'] ?></span>
                        </td>
                        <td><?= $d['nama_peminjam'] ?></td>
                        <td><?= $d['nama_petugas'] ?></td>
                        <td><?= $d['nama_alat'] ?></td>
                        <td class="text-center"><?= $d['qty'] ?></td>
                        <td class="text-center"><?= date('d-m-Y', strtotime($d['tgl_pinjam'])) ?></td>
                        <td class="text-center">
                            <span class="badge bg-<?= $d['status']=='dipinjam'?'warning':'success' ?>">
                                <?= $d['status'] ?>
                            </span>
                        </td>
                    </tr>
                <?php 
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            ❌ Tidak ada data pada periode ini
                        </td>
                    </tr>
                <?php } ?>

                </tbody>

                <!-- FOOTER TOTAL -->
                <?php if ($totalData > 0) { ?>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="5" class="text-end">TOTAL</th>
                        <th class="text-center"><?= $totalQty ?></th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
                <?php } ?>

            </table>

        </div>
    </div>

</main>