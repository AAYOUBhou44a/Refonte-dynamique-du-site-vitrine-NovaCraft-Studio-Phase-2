<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page ?? 'NovaCraft Studio'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="w-[100%] h-[100vh] flex flex-col justify-between">
    <header class="bg-white shadow-md pr-[10px]">
            <nav class="container mx-auto flex justify-between items-center py-4">
            <h1 class="text-2xl font-bold text-blue-600">DigitalWave</h1>
            <ul class="flex space-x-6">
                <li class="<?php echo isset($_SESSION["id"]) ? "" :"" ?>"><a href="/novacraft2/index.php?name=home" class="<?php echo ($page === 'home') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">Accueil</a></li>
                <li class="<?php echo isset($_SESSION["id"]) ? "" :"" ?>"><a href="/novacraft2/index.php?name=services" class="<?php echo ($page === 'services') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?> ">Services</a></li>
                <li class="<?php echo isset($_SESSION["id"]) ? "" :"" ?>"><a href="/novacraft2/index.php?name=about" class="<?php echo ($page === 'about') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">À propos</a></li>
                <li class="<?php echo isset($_SESSION["id"]) ? "" :"" ?>"><a href="/novacraft2/index.php?name=contact" class="<?php echo ($page === 'contact') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">Contact</a></li>
                <li><a href="/novacraft2/index.php?name=signin" class="<?php echo ($page === 'signin') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">signin</a></li>
                <li><a href="/novacraft2/index.php?name=signup" class="<?php echo ($page === 'signup') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">signup</a></li>
                <li class="<?php echo isset($_SESSION["id"]) ? "" :"" ?>"><a href="/novacraft2/index.php?name=profile" class="<?php echo ($page === 'profile') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">Profile</a></li>
            </ul>
            </nav>
    </header>
