<?php
include "header.php";

?>
<style .main { padding-bottom: 70px; }></style>
<main id="main" class="main">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        /* HEADER DASHBOARD */
        .page-title {
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* CARD */
        .card-box {
            border-radius: 18px;
            padding: 20px;
            color: white;
            transition: 0.3s;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .card-box:hover {
            transform: translateY(-5px);
        }

        .bg-alat {
            background: linear-gradient(135deg, #2F6F6D, #6dafad);
        }

        .bg-pinjam {
            background: linear-gradient(135deg, #4CAF50, #84d687);
        }

        .bg-perbaikan {
            background: linear-gradient(135deg, #E7D98A, #d6c46a);
            color: #333;
        }

        .bg-rusak {
            background: linear-gradient(135deg, #dc3545, #ff7d7d);
        }

        .card-icon {
            font-size: 30px;
            opacity: 0.8;
        }

        .table {
            border-radius: 5px;
            overflow: hidden;
        }

        .table th {
            background: #2F6F6D;
            color: white;
        }

        /* ACTIVITY */
        .activity-box {
            background: white;
            padding: 15px;
            border-radius: 12px;
            margin-top: 20px;
        }
    </style>
    </head>

    <body>
        <!-- Content -->
        <div class="page-title d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Dashboard</h4>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card-box bg-alat">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Total Alat</h6>
                            <?php
                            $total_alat = $conn->query("SELECT COUNT(*) as total FROM talat")->fetch_assoc();
                            ?>
                            <h2 style="font-weight:700; font-size:32px;">
                                <?= $total_alat['total'] ?>
                            </h2>

                        </div>
                        <i class="bi bi-tools card-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-box bg-pinjam">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Sedang Dipinjam</h6>
                            <?php
                            $dipinjam = $conn->query("SELECT COUNT(*) as total FROM tpeminjaman WHERE status='dipinjam'")->fetch_assoc();
                            ?>
                            <h2><?= $dipinjam['total'] ?></h2>
                        </div>
                        <i class="bi bi-box-arrow-up card-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-box bg-perbaikan">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Perbaikan</h6>
                            <?php
                            $perbaikan = $conn->query("SELECT SUM(stok_perbaikan) as total FROM talat")->fetch_assoc();
                            ?>
                            <h2><?= $perbaikan['total'] ?></h2>
                        </div>
                        <i class="bi bi-check-circle card-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-box bg-rusak">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Alat Rusak</h6>
                            <?php
                            $rusak = $conn->query("SELECT SUM(stok_rusak) as total FROM talat")->fetch_assoc();
                            ?>
                            <h2><?= $rusak['total'] ?></h2>
                        </div>
                        <i class="bi bi-exclamation-triangle card-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4 mt-4" style="padding:25px;">
            <h5>Data Alat Terbaru</h5>
            <p class="text-muted">Update terakhir: <?= date('d-m-Y') ?></p>
            <table class="table mt-3">
                <thead>
                    <tr>
                        <th>Nama Alat</th>
                        <th>Stok</th>
                        <th>Kategori</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($_GET['lokasi']) && $_GET['lokasi'] != '') {
                        $id_lokasi = $_GET['lokasi'];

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
                    foreach ($alat as $a) {
                        ?>
                        <tr>
                            <td><?= $a['nama_alat'] ?></td>
                            <td><?= $a['stok_tersedia'] ?? '0' ?></td>
                            <td><?= $a['nama_kategori'] ?></td>
                            <td>
                                <?php
                                if ($a['stok_tersedia'] > 0) {
                                    echo '<span class="badge bg-success">Tersedia</span>';
                                } elseif ($a['stok_perbaikan'] > 0) {
                                    echo '<span class="badge bg-warning text-dark">Perbaikan</span>';
                                } elseif ($a['stok_rusak'] > 0) {
                                    echo '<span class="badge bg-danger">Rusak</span>';
                                } else {
                                    echo '<span class="badge bg-secondary">Kosong</span>';
                                }
                                ?>
                            </td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>
        </div>


        </div>
        <div class="mt-4">
            <div class="card shadow-sm mb-4" style="padding:25px;">
                <h5>Data Alat Sedang Dipinjam</h5>

                <table class="table mt-3">
                    <thead>
                        <tr>
                            <th>Nama Alat</th>
                            <th>Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $pinjam = $conn->query("SELECT tpeminjaman.*, talat.nama_alat, tpeminjam.nama_peminjam FROM tpeminjaman JOIN talat ON talat.id_alat = tpeminjaman.id_alat JOIN tpeminjam ON tpeminjam.id_peminjam = tpeminjaman.id_peminjam WHERE tpeminjaman.status = 'dipinjam' ORDER BY tpeminjaman.id_peminjaman DESC");
                        foreach ($pinjam as $p) {
                            ?>
                            <tr>
                                <td><?= $p['nama_alat'] ?></td>
                                <td><?= $p['nama_peminjam'] ?? '-' ?></td>
                                <td><?= $p['tgl_pinjam'] ?? '-' ?></td>
                                <td>
                                    <span class="badge bg-warning text-dark">dipinjam</span>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm mb-4" style="padding:25px;">
    <h5>⚠️ Peminjam Terlambat</h5>

    <table class="table mt-3">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alat</th>
                <th>Batas</th>
                <th>Telat</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $telat = $conn->query("
                SELECT tpeminjaman.*, talat.nama_alat, tpeminjam.nama_peminjam
                FROM tpeminjaman
                JOIN talat ON talat.id_alat = tpeminjaman.id_alat
                JOIN tpeminjam ON tpeminjam.id_peminjam = tpeminjaman.id_peminjam
                WHERE tpeminjaman.status='dipinjam'
                AND tpeminjaman.batas_kembali < CURDATE()
            ");

            foreach ($telat as $t) {
                $telat_hari = ceil((strtotime(date('Y-m-d')) - strtotime($t['batas_kembali'])) / 86400);
                $denda = $telat_hari * 1000;
            ?>
                <tr>
                    <td><?= $t['nama_peminjam'] ?></td>
                    <td><?= $t['nama_alat'] ?></td>
                    <td><?= $t['batas_kembali'] ?></td>
                    <td class="text-danger"><?= $telat_hari ?> hari</td>
                    <td class="text-danger">Rp <?= number_format($denda) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</main>
</body>

</html>
<?php
include "footer.php"
    ?>