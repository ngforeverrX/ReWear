<?php
session_start();
require_once 'config/koneksi.php';
$error = '';

if (isset($_POST['login'])) {
    $temail = trim($_POST['temail']);
    $tpassword = $_POST['tpassword'];

    $db = new Database();
    $data = $db->get("users", ['email' => $temail]);

    //cek apakah user ditemukan
    // var_dump($data);
    // exit;
    // var_dump(password_verify($tpassword, $data['password']));
    // exit;

    if (str_ends_with($temail,'@mhs.uinsaizu.ac.id') && $data && md5($tpassword) == $data['password']) {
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
        } else {
            $error = "Role tidak valid.";
        }
    } else {
        $error = "Email atau password salah.";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Login #7</title>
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

                                <!-- <span class="cl-d-block cl-text-left cl-my-4 cl-text-muted">&mdash; or login with
                                    &mdash;</span>
                                <a class="cl-btn cl-btn-block cl-py-2 btn-google" href="#">
                                    <span class="icon-google cl-mr-3">
                                        <svg class="cl-icon" viewBox="0 0 860 1024" style="vertical-align:-0.0625em"
                                            aria-hidden="true" focusable="false">
                                            <g transform="translate(0,960) scale(1,-1)">
                                                <path
                                                    d="M439 502H853Q856 485 858.0 467.5Q860 450 860 429Q860 335 830...595 203 624.5 232.0Q654 261 669 294Q684 327 688 351H439V502Z">
                                                </path>
                                            </g>
                                        </svg>
                                    </span>
                                    Login with Google
                                </a> -->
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