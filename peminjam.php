<?php
include("header.php");
?>

<style>
    .modal-body label {
        font-weight: 600px;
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
                if (isset($_POST['submit'])) {
                    $nama = $_POST['nama_peminjam'];
                    $kontak = $_POST['kontak'];
                    $alamat = $_POST['alamat'];
                    $jp = $_POST['jenis_peminjam'];

                    if ($nama == null && $kontak == null && $alamat == null && $jp == null) {
                        ?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            Data Peminjam Tidak Boleh Kosong!
                            <button type="button" class="btn-close" data-bs-dismis="alert" aria-label="Close"></button>
                        </div>
                        <?php
                    } else {
                        $conn->query("INSERT INTO tpeminjam (nama_peminjam, kontak, alamat, jenis_peminjam) VALUES ('$nama', '$kontak', '$alamat', '$jp')");
                        ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Data Peminjam Berhasil Disimpan!
                            <button type="button" class="btn-close" data-bs-dismis="alert" aria-label="Close"></button>
                        </div>
                        <?php
                    }
                }

                // UPDATE
                if (isset($_POST['update'])) {

                    $id_peminjam = $_POST['id_peminjam'];
                    $nama = $_POST['nama_peminjam'];
                    $kontak = $_POST['kontak'];
                    $alamat = $_POST['alamat'];
                    $jp = $_POST['jenis_peminjam'];

                    if ($id_peminjam == "") {
                        echo "ID kosong!";
                    }else{
                        $sql = "UPDATE tpeminjam SET nama_peminjam='$nama', kontak='$kontak', alamat='$alamat', jenis_peminjam='$jp' WHERE id_peminjam='$id_peminjam'"; $hasilupdate = $conn->query($sql);
                        if ($hasilupdate) {
                        ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Data Peminjam Berhasil Diperbarui!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-Label="Close"></button>
                        </div>
                        
                        <?php
                        }
                    }
                    }

                    if (isset($_POST['delete'])) {
                    $id_peminjam = $_POST['id_peminjam'];

                    echo $id_peminjam;

                    if ($id_peminjam != null) { 
                    $sql = "DELETE FROM tpeminjam WHERE id_peminjam='$id_peminjam'";
                        $hasilDelete = $conn->query($sql);

                        if ($hasilDelete) {
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    Data Peminjam Berhasil Dihapus!
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>';
                        } else {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    Data Peminjam Gagal Dihapus!
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>';
                        }
                    }
                    }
                ?>

                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title fw-bold style= #2F6F6D"></h5>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalPeminjam">
                        + Tambah Data Peminjam
                    </button>
                </div>

                <form method="POST">
                    <form action="">
                        <div class="modal fade" id="modalPeminjam" tabindex="-1" >
                            <div class="modal-dialog">
                                <div class="modal-content" style="border-radius:15px; ">

                                    <div class="modal-header mb-2">
                                        <h5 class="modal-title">Tambah Data Peminjam</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <form method="POST">
                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="nama">Nama Peminjam</label>
                                            </div>
                                            <div class="">
                                                <input type="text" name="nama_peminjam" id="nama_peminjam" class="form-control"
                                                    placeholder="Masukkan Nama Peminjam...">
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="kode">Kontak</label>
                                            </div>
                                            <div class="">
                                                <input type="text" name="kontak" id="kontak" class="form-control"
                                                    placeholder="Masukkan Kontak...">
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="kode">Alamat</label>
                                            </div>
                                            <div class="">
                                                <input type="text" name="alamat" id="alamat" class="form-control"
                                                    placeholder="Masukkan Alamat...">
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="jenis_peminjam">Jenis Peminjam</label>
                                            </div>
                                            <div class="">
                                                <select name="jenis_peminjam" class="form-control">
                                                    <option value="">Pilih Jenis Peminjam</option>
                                                    <?php
                                                    $jenispeminjam = $conn->query("SELECT * FROM jenispinjam");
                                                    foreach ($jenispeminjam as $jp) {
                                                        echo "<option value='$jp[id_pinjam]'>$jp[jenis_peminjam]</option>";
                                                    }
                                                    ?>
                                                </select>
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
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm p-4">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h4 class="mb-0">Data Peminjam</h4>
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
                                            <th scope="col">Kontak </th>
                                            <th scope="col">Alamat </th>
                                            <th scope="col">Jenis Peminjam </th>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $peminjam = $conn->query("SELECT tpeminjam.*, jenispinjam.jenis_peminjam AS nama_jenis FROM tpeminjam JOIN jenispinjam  ON jenispinjam.id_pinjam = tpeminjam.jenis_peminjam ORDER BY tpeminjam.id_peminjam ASC");
                                        $no = 1;
                                        foreach ($peminjam as $p) {
                                            ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $p['nama_peminjam'] ?></td>
                                                <td><?= $p['kontak'] ?></td>
                                                <td><?= $p['alamat'] ?></td>
                                                <td><?= $p['nama_jenis'] ?></td>


                                                <td>
                                                    <button type="button" class="btn btn-sm btn-warning"
                                                        data-bs-toggle="modal" data-bs-target="#edit<?= $p['id_peminjam'] ?>">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <!--Vertically centered Modal Edit-->
                                                    <div class="modal fade" id="edit<?= $p['id_peminjam'] ?>" tabindex="-1">
                                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-warning">
                                                                    <h5 class="modal-title">Edit Data Peminjam</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <!-- Horizontal Form -->

                                                                    <form method="post">
                                                                        <div class="row mb-3">
                                                                            <label for="id_peminjam"
                                                                                class="col-sm-2 col-form-label">ID</label>
                                                                            <div class="col-sm-10">
                                                                                <input type="number" class="form-control"
                                                                                    id="id_peminjam" name="id_peminjam"
                                                                                    value="<?= $p['id_peminjam'] ?>" readonly>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="nama"
                                                                                class="col-sm-2 col-form-label">Nama
                                                                                Peminjam</label>
                                                                            <div class="col-sm-10">
                                                                                <!-- untuk back end-->
                                                                                <input type="text" class="form-control"
                                                                                    id="nama_peminjam" name="nama_peminjam"
                                                                                    placeholder="Masukkan Nama Peminjam...."
                                                                                    value="<?= $p['nama_peminjam'] ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="kontak"
                                                                                class="col-sm-2 col-form-label">Kontak</label>
                                                                            <div class="col-sm-10">
                                                                                <input type="text" class="form-control"
                                                                                    id="kontak" name="kontak"
                                                                                    placeholder="Masukkan Kontak..."
                                                                                    value="<?= $p['kontak'] ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="alamat"
                                                                                class="col-sm-2 col-form-label">Alamat</label>
                                                                            <div class="col-sm-10">
                                                                                <input type="text" class="form-control"
                                                                                    id="alamat" name="alamat"
                                                                                    placeholder="Masukkan Alamat..."
                                                                                    value="<?= $p['alamat'] ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="jenis_peminjam"
                                                                                class="col-sm-2 col-form-label">Jenis Peminjam</label>
                                                                            <div class="col-sm-10">
                                                                                <select class="form-control" id="jenis_peminjam" name="jenis_peminjam">
                                                                                    <option value="">-- Pilih Peminjam --</option>
                                                                                    <?php
                                                                                    $query = mysqli_query($conn, "SELECT * FROM jenispinjam");
                                                                                    while ($jp = mysqli_fetch_array($query)) {
                                                                                        ?>
                                                                                        <option value="<?= $jp['id_pinjam'] ?>"
                                                                                            <?php if ($jp['id_pinjam'] == $p['jenis_peminjam']) echo "selected"; ?>> 
                                                                                            <?= $jp['jenis_peminjam'] ?>
                                                                                        </option>
                                                                                    <?php } ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        
                                                                        <div class="text-center">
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

                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        data-bs-toggle="modal" data-bs-target="#delete<?= $p['id_peminjam'] ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                    <!--Vertically centered Modal Edit-->
                                                    <div class="modal fade" id="delete<?= $p['id_peminjam'] ?>"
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
                                                                        <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                                                                    </p>
                                                                    <h5>Apakah Anda Yakin?</h5>
                                                                    <p>Data <b><?= $p['nama_peminjam'] ?></b> yang akan dihapus,
                                                                        tidak dapat dikembalikan!</p>

                                                                    <div class="modal-footer justify-content-center">
                                                                        <form method="POST">
                                                                            <input type="hidden" name="id_peminjam" id="id_peminjam"
                                                                                value="<?= $p['id_peminjam'] ?>">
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
