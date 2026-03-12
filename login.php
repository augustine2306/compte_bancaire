<?php
session_start();
include 'connexion.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE username=? AND password=?");
    $stmt->execute([$username,$password]);
    $user = $stmt->fetch();

    if($user){
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit();
    }else{
        $erreur = "Utilisateur ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Connexion</title>

<style>

body{
    font-family: Arial;
    background: #f4f6f9;
}

.login-box{
    width: 350px;
    margin: 120px auto;
    padding: 30px;
    background: white;
    border-radius: 8px;
    box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:10px;
    background:#007BFF;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#0056b3;
}

.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="login-box">

<h2>Connexion Utilisateur</h2>

<?php if(isset($erreur)){ ?>
<div class="error"><?php echo $erreur; ?></div>
<?php } ?>

<form method="POST">

<label>Nom utilisateur</label>
<input type="text" name="username" required>

<label>Mot de passe</label>
<input type="password" name="password" required>

<button type="submit" name="login">Se connecter</button>

</form>

</div>

</body>
</html>