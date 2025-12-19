<?php

$erreursSignup = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = $_POST['email'];
    $password = trim($_POST['password']);

    if(empty($name)){
        $erreursSignup['erreurName'] = "name Invalid";
    }
    if(!filter_var($_POST['email'],FILTER_VALIDATE_EMAIL)){
        $erreursSignup['erreurEmail'] = "email Inavlid";
    }
    if(empty($password)){
        $erreursSignup["erreurPassword"] = "Mot de passe obligatoire";
    }

    if(empty($erreursSignup)){
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password) 
        VALUES (:name, :email, :password)
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":name" => $name,
            ":email" => $email,
            ":password" => $password
        ]);
    }

}

?>