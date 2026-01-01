<?php 
require("connexion.php");
$error = "";
if(isset($_POST["signup"])){
    $f = true;
    if(!empty($_POST["name"]) && !empty($_POST["prenom"]) && !empty($_POST["email"]) && !empty($_POST["password"]) && !empty($_POST["checkpassword"])){
        if($_POST["password"] == $_POST["checkpassword"]){
            $stmt = $connexion->prepare("SELECT email FROM users ");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach($data as $row){
                foreach($row as $key => $value){
                    if($_POST["email"] == $value){
                        $f = false;
                        break;
                    }
                    
                }
            }
            if($f){
                $name = $_POST["name"];
            $prenom = $_POST["prenom"];
            $email = $_POST["email"];
            $password = $_POST["password"];
            trim($name);
            trim($prenom);
            $hash = password_hash($password,PASSWORD_DEFAULT);
            $stmt = $connexion->prepare("INSERT INTO users (name,prenom,email,password) values(?,?,?,?)");
            $stmt->execute([$name,$prenom,$email,$hash]);
            header("location: login.php");
            exit;
            }
            else {
                 $error =  "ce email exixte deja dans la base de donnes";
            }
            
        }
        else {
            $error = "
            les mot de passes de sont pas convenable";
        }
        
    }
    else {
         $error = "les champs sont vides ";
    }
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sign up</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="form">
        <div class="formulaire">
            <?php if (!empty($error)){?>
                 <p id="text_alert1"><?= $error ?></p>

            <?php }?>
    <form action="signup" method="post">
        <h1>Sign Up</h1>
        <label for="name">nom</label><br>
        <input type="text" name="name" class="input"><br>
        <label for="name">prenom</label><br>
        <input type="text" name="prenom" class="input"><br>
        <label for="name">email</label><br>
        <input type="text" name="email" class="input"><br>
        <label for="name">password</label><br>
        <input type="password" name="password" class="input"><br>
        <label for="name">verifie password</label><br>
        <input type="password" name="checkpassword" class="input"><br><br>
        <button type="submit" name="signup">Sign Up</button>
    <a href="login.php" class="a">login up</a>
    </form>
    </div>
    </div>
</body>
</html>
