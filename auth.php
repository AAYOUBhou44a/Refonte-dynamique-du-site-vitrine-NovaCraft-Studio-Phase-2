<?php
session_start();
if(!isset($_SESSION["user_id"])){
    header("/novacraft2/signin");
    exit();
}

?>