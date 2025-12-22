<?php
//session_start();
session_unset();
session_destroy();
header("Location: /novacraft2/signin");
exit(); // Important !
?>