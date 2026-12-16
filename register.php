<?php
require_once 'config/koneksi.php';

if (isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $db = new Database();
    $cek = $db->get('users', ['email' => $email]);

    if (strlen($password) < 8) {
        echo "<script>alert('Password minimal 8 karakter!');</script>";
    } elseif (!str_ends_with($email, '@mhs.uinsaizu.ac.id')) {
        echo "<script>alert('Gunakan email kampus!');</script>";
    } elseif ($cek) {
        echo "<script>alert('Email sudah terdaftar!');</script>";
    } else {
        $data = [
            'nama' => $nama,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user'
        ];

        $db->insert('users', $data);
        echo "<script>alert('Registrasi berhasil, silahkan Log in!'); window.location='login.php';</script>";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Register</title>
    <link rel="stylesheet" href="assets/css/stylecolorlib.css">
</head>

<body>

    <div class="content">
        <div class="cl-container">
            <div class="cl-row">
                <div class="cl-col-md-6">
                    <img src="assets/images/undraw_remotely_2j6y.svg" alt="Image" class="cl-img-fluid">
                </div>
                <div class="cl-col-md-6 contents">
                    <div class="cl-row cl-justify-content-center">
                        <div class="cl-col-md-8">
                            <div class="cl-mb-4">
                                <div class="d-flex justify-content-between align-item-center">
                                    <h3 style="white-space: pre-wrap;">Gabung Bersama ReWear</h3>
                                </div>

                                <p class="cl-mb-4">Buat akun ReWear dan mulai temukan pengalaman jual beli barang
                                    preloved bersama komunitas mahasiswa.</p>
                                <p class="cl-mb-4">Gunakan e-mail kampus untuk mendaftar dan bergabung dengan ReWear!
                                </p>
                            </div>
                            <form action="#" method="post">

                                <div class="cl-form-group first">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" class="cl-form-control" id="nama" name="nama" required>
                                </div>

                                <div class="cl-form-group">
                                    <label for="email">E-mail</label>
                                    <input type="email" class="cl-form-control" id="email" name="email" required>
                                </div>

                                <div class="cl-form-group last cl-mb-4">
                                    <label for="password">Password</label>
                                    <input type="password" class="cl-form-control" minlength="8" id="password" name="password"
                                        required>
                                </div>

                                <input type="submit" name="register" value="Register"
                                    class="cl-btn cl-btn-block cl-btn-primary">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/snippetcolorlib.js"></script>
</body>

</html>