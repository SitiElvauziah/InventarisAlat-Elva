<?php
include("header.php");
?>

<style>

    .modal-content {
        
    }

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
                if (isset($_POST['submit'])) {
                    $nama = $_POST['nama'];
                    $email = $_POST['email'];
                    $usr = $_POST['username'];
                    $role = $_POST['role_id'];


                    if ($nama == null && $email == null && $usr == null && $pass == null && $role == null ) {
                        ?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            Data Pengguna Tidak Boleh Kosong!
                            <button type="button" class="btn-close" data-bs-dismis="alert" aria-label="Close"></button>
                        </div>
                        <?php
                    } else {
                        $pass = $_POST['password'];
                        $hash = password_hash($pass, PASSWORD_DEFAULT);
                        $conn->query("INSERT INTO users (nama, email, username, password, role_id) VALUES ('$nama', '$email', '$usr', '$hash', '$role')");
                        ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Data Pengguna Berhasil Disimpan!
                            <button type="button" class="btn-close" data-bs-dismis="alert" aria-label="Close"></button>
                        </div>
                        <?php
                    }
                }

                

                // UPDATE
                if (isset($_POST['update'])) {

                    $id = $_POST['id'];
                    $nama = $_POST['nama'];
                    $email = $_POST['email'];
                    $usr = $_POST['username'];
                    $pass = $_POST['password'];
                    $role = $_POST['role_id'];

                if (!empty($pass)) {
                    $pass = password_hash($pass, PASSWORD_DEFAULT);
                    $sql = "UPDATE users SET nama='$nama', email='$email', username='$usr', password='$pass', role_id='$role' WHERE id='$id'";
                } else {
                    $sql = "UPDATE users SET nama='$nama', email='$email', username='$usr', role_id='$role' WHERE id='$id'";
                }
                $hasil = $conn->query($sql);
                if (!$hasil) {
                    die("ERROR: " . $conn->error);
                } else {
                    echo "<div class='alert alert-success'>Update berhasil!</div>";
                }
                }

                if (isset($_POST['delete'])) {
                $id = $_POST['id'];

                echo $id;

                if ($id != null) { 
                $sql = "DELETE FROM users WHERE id='$id'";
                    $hasilDelete = $conn->query($sql);

                    if ($hasilDelete) {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                Data Pengguna Berhasil Dihapus!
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
                    <h5 class="card-title fw-bold style= #2F6F6D"></h5>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalPengguna">
                        + Tambah Pengguna
                    </button>
                </div>

                <form method="POST">
                    <form action="">
                        <div class="modal fade" id="modalPengguna" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content" style="border-radius:15px; ">

                                    <div class="modal-header mb-2">
                                        <h5 class="modal-title">Tambah Data Pengguna</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <form method="POST">
                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="nama">Nama</label>
                                            </div>
                                            <div class="">
                                                <input type="text" name="nama" id="nama" class="form-control"
                                                    placeholder="Masukkan Nama Pengguna...">
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="kode">Email</label>
                                            </div>
                                            <div class="">
                                                <input type="text" name="email" id="email" class="form-control"
                                                    placeholder="Masukkan Email Pengguna...">
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div>
                                                <label for="tgl_masuk">Username</label>
                                            </div>
                                            <div>
                                                <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan Username ">
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="stok">Password</label>
                                            </div>
                                            <div class="">
                                                <input type="text" name="password" id="password" class="form-control"
                                                    placeholder="******">
                                            </div>
                                        </div>

                                        <div class="row mb-3 px-4">
                                            <div class="">
                                                <label for="kategori">Role</label>
                                            </div>
                                            <div class="">
                                                <select name="role_id" class="form-control">
                                                    <option value="">Pilih Role</option>
                                                    <?php
                                                    $role = $conn->query("SELECT id, nama_role FROM role");
                                                    foreach ($role as $r) {
                                                        echo "<option value='$r[id]'>$r[nama_role]</option>";
                                                    }
                                                    ?>
                                                </select>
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

                        <div class="card shadow-sm p-4">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h4 class="mb-0">Data Pengguna</h4>
                                    </div>
                                </div>
                                <p><!-- Table with stripped rows -->
                                <table class="table table-hover">
                                    <div class="row mb-3 justify-content-end">
                                        <div class="col-sm-4">
                                            <input type="text" id="search" placeholder="Search..." class="form-control">
                                        </div>
                                    </div>
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Nama </th>
                                            <th scope="col">Email </th>
                                            <th scope="col">Role </th>
                                            <th scope="col">Aksi </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $user = $conn->query("SELECT users.*,users.nama, users.email, role.nama_role, role.color_pill FROM users JOIN role ON users.role_id = role.id  ORDER BY users.id ASC");
                                        $no = 1;
                                        foreach ($user as $u) {
                                            ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $u['nama'] ?></td>
                                                <td><?= $u['email'] ?></td>
                                                <td><?= $u['nama_role'] ?></td>

                                                <td>
                                                    <button type="button" class="btn btn-sm btn-warning"
                                                        data-bs-toggle="modal" data-bs-target="#edit<?= $u['id'] ?>">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <!--Vertically centered Modal Edit-->
                                                    <div class="modal fade" id="edit<?= $u['id'] ?>" tabindex="-1">
                                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-warning">
                                                                    <h5 class="modal-title">Edit Data Pengguna</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <!-- Horizontal Form -->

                                                                    <form method="post">
                                                                        <div class="row mb-3">
                                                                            <label for="id"
                                                                                class="col-sm-2 col-form-label">ID</label>
                                                                            <div class="col-sm-10">
                                                                                <input type="number" class="form-control"
                                                                                    id="id" name="id"
                                                                                    value="<?= $u['id'] ?>" readonly>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="nama"
                                                                                class="col-sm-2 col-form-label">Nama
                                                                                </label>
                                                                            <div class="col-sm-10">
                                                                                <!-- untuk back end-->
                                                                                <input type="text" class="form-control"
                                                                                    id="nama" name="nama"
                                                                                    placeholder="Masukkan Nama Pengguna...."
                                                                                    value="<?= $u['nama'] ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="email"
                                                                                class="col-sm-2 col-form-label">Email
                                                                                </label>
                                                                            <div class="col-sm-10">
                                                                                <input type="email" class="form-control"
                                                                                    id="email" name="email"
                                                                                    placeholder="Masukkan Email Pengguna..."
                                                                                    value="<?= $u['email'] ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="username"
                                                                                class="col-sm-2 col-form-label">Username
                                                                                </label>
                                                                            <div class="col-sm-10">
                                                                                <input type="text" class="form-control"
                                                                                    id="username" name="username"
                                                                                    placeholder="Masukkan Username..."
                                                                                    value="<?= $u['username'] ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="password"
                                                                                class="col-sm-2 col-form-label">Password
                                                                                </label>
                                                                            <div class="col-sm-10">
                                                                                <input type="password" class="form-control"
                                                                                    id="password" name="password"
                                                                                    placeholder="Kosongkan jika tidak diubah"
                                                                                    >
                                                                            </div>
                                                                        </div>
                                                                        
                                                                        
                                                                        <div class="row mb-3">
                                                                            <label for="role"
                                                                                class="col-sm-2 col-form-label">Role</label>
                                                                            <div class="col-sm-10">
                                                                                <select class="form-control" id="role_id" name="role_id">
                                                                                    <option value="">-- Pilih Role --</option>
                                                                                    <?php
                                                                                    $query = mysqli_query($conn, "SELECT * FROM role");
                                                                                    while ($r = mysqli_fetch_array($query)) {
                                                                                        ?>
                                                                                        <option value="<?= $r['id'] ?>"
                                                                                        <?php if ($r['id'] == $u['role_id']) echo "selected"; ?>>
                                                                                        <?= $r['nama_role'] ?>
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
                                                        data-bs-toggle="modal" data-bs-target="#delete<?= $u['id'] ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                    <!--Vertically centered Modal Edit-->
                                                    <div class="modal fade" id="delete<?= $u['id'] ?>"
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
                                                                    <p>Data <b><?= $u['nama'] ?></b> yang akan dihapus,
                                                                        tidak dapat dikembalikan!</p>

                                                                    <div class="modal-footer justify-content-center">
                                                                        <form method="POST">
                                                                            <input type="hidden" name="id" id="id"
                                                                                value="<?= $u['id'] ?>">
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