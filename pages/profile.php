<?php 
include "auth.php";
?>

<div class="h-[100%] bg-gray-100 flex flex-col items-center py-20">
    <!-- Card du profil -->
    <div class="bg-white shadow-lg rounded-xl w-full max-w-md p-8">
        <!-- En-tête : profil + logout -->
        <div class="flex justify-between items-center mb-6">
            <div class="profile h-24 w-24 bg-gray-800 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
            </div>
            <a href="/novacraft2/logout.php" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-red-600 transition-colors">Log out</a>
        </div>

        <!-- Infos utilisateur -->
        <div class="space-y-4">
            <div class="flex justify-between border-b pb-2">
                <span class="font-semibold text-gray-700">Nom :</span>
                <span class="text-gray-900"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-semibold text-gray-700">Email :</span>
                <span class="text-gray-900"><?php echo htmlspecialchars($_SESSION["user_email"]); ?></span>
            </div>
        </div>
    </div>
</div>