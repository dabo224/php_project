<?php
$servername = "localhost";
$dbname = "AppiV24";
$username = "root";
$password = "";
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8",
    $username,$password);
    // Message de connexion réussie
    
}
catch (Exception $e) {
die("Connexion erronée". $e->getMessage());
echo"Veuillez vérifier les infos de la connexion à la base de données
";
}


?>