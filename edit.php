<?php
require("connexion.php");
session_start();
if(!isset($_SESSION["email"])){
    session_destroy();
    header("location: login.php");
    exit();
}
 $stmt = $connexion->prepare("SELECT * FROM users where email = ?");
    $stmt->execute([$_SESSION["email"]]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$data){
        session_destroy();
        header("location: login.php");
    }
    if(isset($_POST["signup"])){
        if(!empty($_POST["name"]) && !empty($_POST["prenom"]) &&!empty($_POST["email"]) ){
            $nom = $_POST["name"];
            $prenom = $_POST["prenom"];
            $email = $_POST["email"];
            if(!empty($_POST["password"])  && !empty($_POST["checkpassword"])){
                if($_POST["password"] == $_POST["checkpassword"]){
                    $password = $_POST["password"];
                    $hash = password_hash($password,PASSWORD_DEFAULT);
                    $stmt = $connexion->prepare("UPDATE users set name = ? , prenom = ? , email = ? , password = ? where email = ?");
                    $stmt->execute([$nom,$prenom,$email,$hash,$_SESSION["email"]]);
                    echo "modifications avec success";
                    header("location: dashbord.php");
                    //session_destroy();
                    //exit();
                }
                else {
                    echo "les mots ne sont pas convenables";
                }
            
        
        }
        else {
            
                $stmt = $connexion->prepare("UPDATE users set name = ? , prenom = ? , email = ?  where email = ?");
                    $stmt->execute([$nom,$prenom,$email,$_SESSION["email"]]);
                    echo "modifications avec success";
                    header("location: dashbord.php");
            
        }
    }
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/edit.css">
</head>
<body>
    <form action="edit.php" method="post">
        <h1>Edit Your Profile <?php $data["name"] ?></h1>
        <label for="name">nom</label><br>
        <input type="text" name="name" value="<?php echo $data["name"] ; ?>"><br>
        <label for="name">prenom</label><br>
        <input type="text" name="prenom" value="<?php echo $data["prenom"] ; ?>"><br>
        <label for="name">email</label><br>
        <input type="text" name="email" value="<?php echo $data["email"] ; ?>"><br>
        <label for="name">password</label><br>
        <input type="password" name="password" class="input"><br>
        <label for="name">verifie password</label><br>
        <input type="password" name="checkpassword" class="input"><br><br>
        <button type="submit" name="signup">modifie</button>
</body>
</html>