<?php
include "config/db.php";

session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
$id = isset($_SESSION['id']) ? (int) $_SESSION['id'] : 0;
$query = mysqli_query($conn, "SELECT users.id as user_id, users.nama, users.email, role.id as role_id, role.nama_role, role.color_pill FROM users JOIN role ON users.role_id = role.id WHERE users.id = $id");

if (!$query) {
  die(mysqli_error($conn));
}

$user = mysqli_fetch_assoc($query);

if (!$user) {
  session_destroy();
  header("Location: login.php");
  exit;
}

// SET SESSION DARI SINI
$_SESSION['role'] = $user['nama_role'];
$_SESSION['nama'] = $user['nama']; // penting juga

if (isset($_POST['logout'])) {
  session_unset();
  session_destroy();
  header("Location: login.php");
  exit;
}


?>


<!DOCTYPE html>
<html lang="en">

<head>


  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<style>
  .header {
    height: 60px;
    width: 100%;
    background: #ffffff;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    border-bottom: 1px solid #ddd;
  }

  .dropdown-toggle::after {
    margin-left: 10px;
  }

  .dropdown-menu {
    z-index: 9999 !important;
  }

  /* Sidebar */
  .sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    top: 60px;
    left: 0;
    background: linear-gradient(180deg, #2F6F6D, #245857);
    color: white;
    padding: 20px 15px;
    transition: all 0.3s;
  }

  .sidebar h4 {
    font-weight: 700;
    margin-bottom: 25px;
    text-align: center;
  }

  .sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #eaeaea;
    padding: 10px 12px;
    text-decoration: none;
    border-radius: 10px;
    margin-bottom: 8px;
    transition: 0.2s;
    font-size: 16px;
  }

  .sidebar a i {
    font-size: 18px;
  }

  .sidebar a:hover {
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    transform: translateX(5px);
  }

  .sidebar a.active {
    background: #ffffff;
    color: #2F6F6D;
    font-weight: 600;
  }

  .sidebar.collapsed {
    margin-left: -240px;
  }

  /* sidebar tutup */
  .sidebar.collapsed {
    margin-left: -240px;
  }

  /* konten ikut geser */
  body.toggle .main {
    margin-left: 0 !important;
  }

  /* default */
  .main {
    margin-left: 240px;
    padding: 20px;
    background: #f5f7f8;
    min-height: 100vh;
  }

  .toggleSidebar {
    transition: 0.3s;
  }

  #toggleSidebar {
    margin-left: 8px;
    border-radius: 10px;
    background: #2F6F6D;
    color: white;
    border: none;
  }



</style>

<body>

  <div class="header">
  <div class="d-flex align-items-center">

    <img src="Logo MyTools Fixxx.png" width="70" class="me-2" >
    <strong style="color:#2F6F6D;">MyTools</strong>

    <button id="toggleSidebar" class="btn shadow-sm ms-2"
      style="background:#2F6F6D; color:white; border-radius:10px; margin-left: 5%; ">
      <i class="bi bi-list"></i>
    </button>
  </div>
      <div class="dropdown">
      <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" role="button"
        data-bs-toggle="dropdown" aria-expanded="false">
        
        <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['username']; ?>&background=2F6F6D&color=fff"
          width="40" height="40" class="rounded-circle me-2">
      </a>

      <ul class="dropdown-menu dropdown-menu-end shadow">
        <li>
          <form method="POST">
            <button class="dropdown-item text-danger" type="submit" name="logout">
              <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>
  <!-- Sidebar -->
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
      <?php
      if ($_SESSION['role'] == 'admin') {
        ?>
        <div class="text-center mb-4">
          <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['username']; ?>&background=fff&color=2F6F6D"
            class="rounded-circle mb-2" width="60">
          <p><?= $_SESSION['role']; ?></p>
        </div>
        <li><a href="dashboard.php">
            <i class="bi bi-house"></i>Dashboard</a></li>
        <li><a href="kategori.php">
            <i class="bi bi-tags"></i>Data Kategori</a></li>
        <li><a href="lokasi.php">
            <i class="bi bi-geo-alt"></i>Data Lokasi</a></li>
        <li><a href="alat.php">
            <i class="bi bi-tools"></i>Data Alat</a></li>
        <li><a href="peminjam.php">
            <i class="bi bi-people"></i>Data Peminjam</a></li>
        <li><a href="peminjaman.php">
            <i class="bi bi-arrow-left-right"></i>Peminjaman</a></li>
        <li><a href="user.php">
            <i class="bi bi-file-earmark"></i>Data Pengguna</a></li>
        <?php
      }

      if ($_SESSION['role'] == 'petugas') {
        ?>
        <div class="text-center mb-4">
          <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['username']; ?>&background=fff&color=2F6F6D"
            class="rounded-circle mb-2" width="60">
          <p><?= $_SESSION['role']; ?></p>
        </div>
        <li><a href="dashboard.php">
            <i class="bi bi-house"></i>Dashboard</a></li>
        <li><a href="peminjam.php">
            <i class="bi bi-people"></i>Data Peminjam</a></li>
        <li><a href="peminjaman.php">
            <i class="bi bi-arrow-left-right"></i>Peminjaman</a></li>
        <?php
      }
      ?>
    </ul>
  </aside>

  <script>
    document.getElementById("toggleSidebar").addEventListener("click", function () {
      document.body.classList.toggle("toggle");
      document.querySelector(".sidebar").classList.toggle("collapsed");
    });
  </script>

  </main>
</body>