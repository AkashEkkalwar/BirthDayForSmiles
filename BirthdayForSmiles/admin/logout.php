<?php
session_start();
session_destroy();
header("Location: /BirthdayForSmiles/admin/login.php");
exit();
?>
