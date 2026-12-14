<?php
/**
 * logout.php
 * Mengakhiri session lalu mengarahkan kembali ke halaman login.
 */
session_start();

$_SESSION = [];
session_unset();
session_destroy();

header('Location: auth.php');
exit;
