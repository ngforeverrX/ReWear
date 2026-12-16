<?php
session_start();
require_once 'config/koneksi.php';

if (isset($_POST['login'])) {
    $temail = trim($_POST['temail']);
    $tpassword = $_POST['tpassword'];

    $db = new Database();
    $data = $db->get("users", ['email' => $temail]);

    if (
        str_ends_with($temail, '@mhs.uinsaizu.ac.id') && $data &&
        (password_verify($tpassword, $data['password']) || md5($tpassword) == $data['password'])
    ) {

        $role = $data['role'];

        if (in_array($role, ['admin', 'user'])) {
            session_regenerate_id(true);

            $_SESSION[$role] = true;
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['role'] = $role;

            if ($role == 'user') {
                header("Location: user/index.php?page=katalog");
            } else {
                header("Location: admin/index.php");
            }
            exit;
        }
    } else {
        echo "<script>alert('Email atau password salah!');</script>";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Login</title>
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
                                    <h3 style="white-space: pre-wrap;">Masuk ke ReWear</h3>
                                </div>

                                <p class="cl-mb-4">Masuk ke ReWear dan mulai jual beli barang preloved bersama komunitas
                                    mahasiswa.</p>
                                <p class="cl-mb-4">Jangan lupa gunakan ekstensi e-mail kampus yaa...</p>
                            </div>
                            <form action="#" method="post">
                                <div class="cl-form-group first">
                                    <label for="email">E-mail</label>
                                    <input type="text" class="cl-form-control" id="email" name="temail" required>

                                </div>
                                <div class="cl-form-group last cl-mb-4">
                                    <label for="password">Password</label>
                                    <input type="password" class="cl-form-control" id="password" name="tpassword"
                                        required>
                                </div>

                                <div class="cl-d-flex cl-mb-5 cl-align-items-center">
                                    <label class="control control--checkbox cl-mb-0"><span class="caption">Remember
                                            me</span>
                                        <input type="checkbox" checked="checked" />
                                        <div class="control__indicator"></div>
                                    </label>
                                    <span class="cl-ml-auto"><a href="#" class="forgot-pass">Forgot Password</a></span>
                                </div>

                                <input type="submit" name="login" value="Log In"
                                    class="cl-btn cl-btn-block cl-btn-primary">

                                <a href="register.php" class="cl-btn cl-btn-block cl-btn-primary"
                                    style="color: white; text-decoration: none;">
                                    Register
                                </a>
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