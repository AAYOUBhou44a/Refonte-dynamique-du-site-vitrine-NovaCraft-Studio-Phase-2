<?php

$name = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),"/");
$name = $name === "" ? "home" : $name;

$pagesValides = ["home", "services", "about", "contact"];

if(in_array($name, $pagesValides)){
    $page = $name;
}else{
    $page = "404";
}

$path = __DIR__ . "/../pages/$page.php";

include __DIR__ . "/../templates/layout.php";
?>