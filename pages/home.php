<?php include __DIR__ . "/../auth.php"; ?>


<section class="container mx-auto py-20 text-center relative">
  <h1 class="absolute top-0 text-xl text-blue-600 font-bold<?php echo isset($_SESSION["user_id"]) ? "" : "hidden" ?>">Bienvenue <?php echo htmlspecialchars( $_SESSION["user_name"]); ?></h1>
  <h2 class="text-4xl font-bold mb-6">Propulsez votre entreprise vers le digital</h2>
  <p class="text-lg mb-8 text-gray-600">Création de sites Web, automatisation, solutions digitales sur mesure.</p>
  <a href="/novacraft2/index.php?name=services" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700">Voir nos services</a>
</section>


