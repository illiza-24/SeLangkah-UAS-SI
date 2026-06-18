<?php
session_start();
session_destroy();
header('Location: /selangkah/admin/login.php');
exit;
?>