<?php
// // session_start();
// if(!isset($_SESSION["user_id"])){
//     header("Location: /novacraft2/pages/signin.php");
//     exit();
// }

// auth.php


// Pages publiques
$publicPages = ['signin', 'signup'];

// Page actuelle
$currentPage = $_GET['name'] ?? 'home';

// Si l'utilisateur n'est pas connecté et qu'il essaie d'accéder à une page privée
if (!isset($_SESSION['user_id']) && !in_array($currentPage, $publicPages)) {
    header("Location: index.php?name=signin");
    exit();
}
?>