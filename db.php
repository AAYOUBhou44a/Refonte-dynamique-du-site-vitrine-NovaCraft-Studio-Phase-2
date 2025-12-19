<?php
$dbname = "novacraft";
$user = "root";
$password = "123JKLaze";
$host = "localhost";

try{
   $pdo = new PDO(
    "mysql:$host;dbname=$dbname;charset=utf8",
    $user,
    $password
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "Vous étez connecté au base de données";
}catch(PDOException $e){
    echo "Erreur :  " . $e->getMessage();
}


?>