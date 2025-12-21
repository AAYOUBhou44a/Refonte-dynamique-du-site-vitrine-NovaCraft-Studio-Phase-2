<?php
include "auth.php";

$route = trim($_SERVER['REQUEST_URI'], '/');

$route = str_replace('novacraft2', '', $route);
$route = trim($route, '/');

$route = $route === '' ? 'home' : $route;

$routesValides = ['home', 'services', 'about', 'contact', 'signin', 'signup'];

$page = in_array($route, $routesValides) ? $route : '404';

$path = __DIR__ . '/pages/' . $page . '.php';

require __DIR__ . '/templates/layout.php'; 