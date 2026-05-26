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
        <div class="col-lg-12">
            <?php
            if (isset($_POST['submit'])) {
                $nama = $_POST['nama_kategori'];

                if ($nama == null) {
                    ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        Data Kategori Tidak Boleh Kosong!
                        <button type="button" class="btn-close" data-bs-dismis="alert" aria-label="Close"></button>
                    </div>
                    <?php
                } else {
                    $conn->query("INSERT INTO tkategori (nama_kategori) VALUES ('$nama')");
                    ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Data Kategori Berhasil Disimpan!
                        <button type="button" class="btn-close" data-bs-dismis="alert" aria-label="Close"></button>
                    </div>
                    <?php
                }
            }

            // UPDATE
            if (isset($_POST['update'])) {

                $id = $_POST['id_kategori'];
                $nama = $_POST['nama_kategori'];

                $sql = "UPDATE tkategori SET nama_kategori='$nama' WHERE id_kategori='$id'";
                $hasilupdate = $conn->query($sql);
                if ($hasilupdate) {
                    ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Data Kategori Berhasil Diperbarui!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-Label="Close"></button>
                    </div>
                    <?php
                }
            }


            if (isset($_POST['delete'])) {
                $id = $_POST['id_kategori'] ?? null;

                $cek = $conn->query("SELECT * FROM talat WHERE id_kategori='$id'");

                if ($cek->num_rows > 0) {
                    echo "<div class='alert alert-warning'>
                ❌ Kategori masih dipakai di data alat!</div>";
                } else {
                    $sql = "DELETE FROM tkategori WHERE id_kategori='$id'";
                    $hasilDelete = $conn->query($sql);

                    if ($hasilDelete) {
                        ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Data Kategori Berhasil Dihapus!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-Label="Close"></button>
                    </div>
                    <?php
                }
            }
            }

            ?>
            <div class="card shadow-sm p-4">
                <!-- HEADER -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-0">Data Kategori</h4>
                    </div>
                </div>
                <!-- FORM INPUT -->
                <form method="POST" class="row align-items-center g-2 mt-2 mb-4">
                    <div class="col-md-6 mt-4">
                        <label class="form-label mb-2">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control"
                            placeholder="Masukkan Nama Kategori..." required>
                    </div>
                    <div class="col-md-3 mt-5 mb-0 d-flex justify-content-end gap-2 ">
                        <button type="submit" name="submit" class="btn btn-success">
                            + Tambah
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            Reset
                        </button>
                    </div>
                </form>

                <div class="card shadow-sm p-4">
                    <div class="card-body">
                        <p><!-- Table with stripped rows -->
                        <table class="table table-hover ">
                            <div class="row mb-3 justify-content-end">
                                        <div class="col-sm-4">
                                            <input type="text" id="search" placeholder="Search..." class="form-control">
                                        </div>
                                    </div>
                            <thead>
                                <tr>
                                    <th scope="col">id_kategori </th>
                                    <th scope="col">Kategori </th>
                                    <th scope="col">Aksi </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $tkategori = $conn->query("SELECT * FROM tkategori");
                                foreach ($tkategori as $k) {
                                    ?>
                                    <tr>
                                        <td><?= $k['id_kategori'] ?></td>
                                        <td><?= $k['nama_kategori'] ?></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#edit<?= $k['id_kategori'] ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <!--Vertically centered Modal Edit-->
                                            <div class="modal fade" id="edit<?= $k['id_kategori'] ?>" tabindex="-1">
                                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-warning">
                                                            <h5 class="modal-title">Edit Data Kategori</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!-- Horizontal Form -->

                                                            <form method="post">
                                                                <div class="row mb-3">
                                                                    <label for="id_kategori"
                                                                        class="col-sm-2 col-form-label">ID</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="number" class="form-control"
                                                                            id="id_kategori" name="id_kategori"
                                                                            value="<?= $k['id_kategori'] ?>" readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label for="nama" class="col-sm-2 col-form-label">Nama
                                                                        Kategori</label>
                                                                    <div class="col-sm-10">
                                                                        <!-- untuk back end-->
                                                                        <input type="text" class="form-control"
                                                                            id="nama_kategori" name="nama_kategori"
                                                                            placeholder="Masukkan Nama Kategori...."
                                                                            value="<?= $k['nama_kategori'] ?>">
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

                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#delete<?= $k['id_kategori'] ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            <!--Vertically centered Modal Edit-->
                                            <div class="modal fade" id="delete<?= $k['id_kategori'] ?>" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-danger">
                                                            <h5 class="modal-title">Hapus Data</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close">
                                                            </button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <p style="font-size: 100px;">
                                                                <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                                                            </p>
                                                            <h5>Apakah Anda Yakin?</h5>
                                                            <p>Data <b><?= $k['nama_kategori'] ?></b> yang akan dihapus,
                                                                tidak dapat dikembalikan!</p>

                                                            <div class="modal-footer justify-content-center">
                                                                <form method="POST">
                                                                    <input type="hidden" name="id_kategori" id="id_kategori"
                                                                        value="<?= $k['id_kategori'] ?>">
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
                </div>
            </div>
            </form>
    </section>
</main>