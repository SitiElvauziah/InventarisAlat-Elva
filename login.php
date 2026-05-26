<?php
include("config/db.php");
session_start();

if (isset($_SESSION['username']) && $_SESSION['role'] != NULL) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #faffe1, #e6f5ff);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* CARD BESAR */
        .login-card {
            display: flex;
            width: 800px;
            height: 500px;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            background: white;
        }

        /* KIRI (LOGO) */
        .left-side {
            width: 60%;
            background: #fde37b;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

        }


        .left-side img {
            width: 250px;
            margin-bottom: 0%;
        }

        .left-side h3 {
            color: #1C626E;
            margin-top: 0px;
            padding: 0px;
            font-weight: bold;
        }



        /* KANAN (FORM) */
        .right-side {
            width: 60%;
            padding: 40px;
            margin-top: 40px;
        }

        .right-side h3 {
            color: #1C626E;
            font-weight: bold;
            margin-top: 0px;

        }

        .btn-login {
            background: #1C626E;
            color: white;
            border-radius: 10px;
            margin-top: 10%;
        }

        .btn-login:hover {
            background: #1C626E;
        }

        .input-group-text {
            background: #f1f3f5;
        }

        .form-control {
            border-radius: 0 10px 10px 0;
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <!-- KIRI -->
        <div class="left-side">
            <img src="logo.jpeg">
            <h3>MyTools</h3>
            <p style="color:gray;">Sistem Inventaris Alat</p>
        </div>

        <!-- KANAN -->
        <div class="right-side">
            <h3>Selamat Datang!</h3>
            <p style="color:gray;">Silakan login untuk melanjutkan</p>

            <?php
            if (isset($_POST['kirim'])) {
                $username = mysqli_real_escape_string($conn, $_POST['username']);
                $password = $_POST['password'];

                $query = mysqli_query($conn, "SELECT users.*, role.nama_role 
                FROM users 
                JOIN role ON users.role_id = role.id 
                WHERE username='$username'");

                $user = mysqli_fetch_assoc($query);

                if ($user) {
                    if (password_verify($password, $user['password'])) {

                        $_SESSION['id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['role'] = $user['nama_role'];

                        echo "<div class='alert alert-success'>Login sebagai <b>{$user['nama_role']}</b></div>";

                        echo "<script>
                        setTimeout(function(){
                            window.location.href='dashboard.php';
                        },1000);
                    </script>";

                    } else {
                        echo "<div class='alert alert-danger'>Password salah!</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>Username tidak ditemukan!</div>";
                }
            }
            ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Username</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person-fill"></i>
                        </span>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username..."
                            required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password..."
                            required>
                    </div>
                </div>

                <button class="btn btn-login w-100" name="kirim">Login</button>
            </form>

        </div>

    </div>

    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>