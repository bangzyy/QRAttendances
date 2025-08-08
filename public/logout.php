<?php
session_start();
session_unset();
session_destroy();

// redirect ke halaman login
header("Location: /project_tk/public/login.php");
exit;
?>
