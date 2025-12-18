<?php
session_start();
session_destroy();
header("Location:loginconf.php");
exit;
?>