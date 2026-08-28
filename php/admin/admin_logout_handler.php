<?php
session_start();
session_destroy();
header("Location: ../../Admin/admin_login.php");
exit();