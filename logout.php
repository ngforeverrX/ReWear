<?php
session_start();

session_unset();
session_destroy();

header("Location: /ReWear/index.php");
exit;