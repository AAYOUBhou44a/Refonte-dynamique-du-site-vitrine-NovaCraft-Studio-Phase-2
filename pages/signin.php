<?php 
include __DIR__ . "/../controller/signinController.php";
?>
   
   
   
<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page ?? 'NovaCraft Studio'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="w-[100%] h-[100vh] flex flex-col justify-between">
    <header class="bg-white shadow-md">
            <nav class="container mx-auto flex justify-between items-center py-4">
            <h1 class="text-2xl font-bold text-blue-600">DigitalWave</h1>
            <ul class="flex space-x-6">
                <li><a href="/novacraft2/index.php?name=home" class="<?php echo ($page === 'home') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">Accueil</a></li>
                <li><a href="/novacraft2/index.php?name=services" class="<?php echo ($page === 'services') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?> ">Services</a></li>
                <li><a href="/novacraft2/index.php?name=about" class="<?php echo ($page === 'about') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">À propos</a></li>
                <li><a href="/novacraft2/index.php?name=contact" class="<?php echo ($page === 'contact') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">Contact</a></li>
                <li><a href="/novacraft2/index.php?name=signin" class="<?php echo ($page === 'signin') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">signin</a></li>
                <li><a href="/novacraft2/index.php?name=signup" class="<?php echo ($page === 'signup') ? 'text-blue-600 font-medium' : 'hover:text-blue-600' ?>">signup</a></li>
            </ul>
            </nav>
    </header> -->
   
<form method="POST"  class="signin h-[300px] w-[400px] bg-white flex flex-col rounded-xl p-[25px] gap-[20px] ml-[38%] border shadow ">
    <h1 class="font-bold text-3xl">Log in</h1>
    <input type="email" placeholder="Enter your email" name="email" required class="w-[100%] h-[50px] pl-[10px] rounded border border-[2px]">
    <h6 class="text-red-500"><?php echo isset($erreursSignin['erreurEmail']) ? $erreursSignin['erreurEmail'] : "" ?></h6>
    <input type="password" placeholder="Enter the password" name="password" required class="w-[100%] h-[50px] pl-[10px] rounded border border-[2px]">
    <h6 class="text-red-500"><?php echo isset($erreursSignin['erreurPassword']) ? $erreursSignin['erreurPassword'] : "" ?></h6>
    <input type="submit" value="Log in" required class="w-[100%] h-[50px] bg-[#12ABC4] pl-[10px] rounded flex justify-center text-xl">
</form>

<!-- 

    <footer class="bg-gray-900 text-white py-6 text-center">
            <p>© 2025 DigitalWave Solutions. Tous droits réservés.</p>
    </footer>
</body>
</html> -->
<!-- w-[100%] h-[100vh] flex justify-center items-center bg-[#0D2831] -->