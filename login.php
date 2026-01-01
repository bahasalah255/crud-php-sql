<?php
require("connexion.php");
$error = "";
if(isset($_POST["submit"])){
    if(!empty($_POST["email"]) && !empty($_POST["password"])){
        $email = $_POST["email"];
        $password = $_POST["password"];
        $stmt = $connexion->prepare("SELECT * FROM users where email = ? ");
        $stmt->execute([$email]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if($data && password_verify($password,$data["password"])){
            echo "login avec success";
            session_start();
            $_SESSION["email"] = $email;
            $_SESSION["password"] = $hash;
            header("location: dashbord.php");
            exit;
        }
        else {
            $error = "votre email ou mot de passe est incorrect";
        }
    }
    else {
        $error = "les champs sont vides";
    }
}

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/style1.css">
</head>
<body>
    <form action="" method="post">
        <h1>Log In </h1>
        <?php if(!empty($error)){?>
            <p id="text_alert1"><?= $error ?></p>

        <?php }?>
         <label for="name">email</label><br>
        <input type="email" name="email" class="input"><br>
         <label for="password">password</label><br>
        <input type="password" name="password" class="input"><br>
        <input type="submit" name="submit" value="log in" class="input">
        <button><a href="signup.php">sign up</a></button>
    </form>
</body>
</html>