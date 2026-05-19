<?php
session_start();
session_destroy();
header('Location: try_page.tpl.php');
exit();
?>