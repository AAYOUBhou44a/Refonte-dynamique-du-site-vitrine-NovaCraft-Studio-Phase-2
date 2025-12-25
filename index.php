<?php
session_start();
include "auth.php";

$page = $_GET["name"];

$page = $page === '' ? 'signin' : $page;

$pagesValides = ['home', 'services', 'about', 'contact', 'signup', "signin", "profile"];

$page = in_array($page, $pagesValides) ? $page : '404';

include "templates/header.php";
$path = "pages/$page.php";
include $path;
include "templates/footer.php";