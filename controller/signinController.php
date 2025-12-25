<?php
// session_start();

require_once __DIR__ . "/../db.php";


$erreursSignin = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $erreursSignin['erreurEmail'] = "email Inavlid";
    }
    if(empty($password)){
        $erreursSignin["erreurPassword"] = "Mot de passe obligatoire";
    }

    if(empty($erreursSignin)){
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if(!$user || !password_verify($password, $user['password']) ){
            $erreursSignin['erreurLogin'] = "Email ou password incorrect";
        }else{
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];
            header("Location: index.php?name=home");
            exit();
        }
    }

}

?>