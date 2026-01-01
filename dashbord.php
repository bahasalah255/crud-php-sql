<?php 
require("connexion.php");
session_start();
if(!isset($_SESSION["email"])){
    header("location: login.php");
    exit;
}

    $stmt = $connexion->prepare("SELECT * FROM users where email = ?");
    $stmt->execute([$_SESSION["email"]]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$data){
        session_destroy();
        header("location: login.php");
    }
    

if(isset($_POST["logout"])){
    session_unset();
        session_destroy();
        header("location: login.php");
        exit();
    }

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/dash.css">
</head>
<body>
    <table border="1">
        <tr>
            <th>email</th>
            <th>name</th>
            <th>prenom</th>
            <th>date d'inscription</th>
            <th>actions</th>
        </tr>
        <tr>
            <td><?php echo $data['email'] ;?></td>
            <td><?php echo $data['name'] ;?></td>
            <td><?php echo $data['prenom'] ;?></td>
            <td><?php echo $data['date_inscription'] ;?></td>
            <td><button><a href="edit.php">edit</a></button></td>
        </tr>
    </table>
    <form action="dashbord.php" method="post">
    <button type="submit" name="logout">log out</button>
    </form>
    
</body>
</html>