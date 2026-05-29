<?php
include("connexion.php");

try {
    // Création de la procédure d'insertion des clients
    $sql = "
    CREATE PROCEDURE IF NOT EXISTS insertionclient(
        pnom varchar(20),
        psexe varchar(10),
        pville varchar(20),
        ptel bigint,
        pphoto varchar(34)
    )
    begin
        insert into clients(nom,sexe,ville,tel,photo)
        values(pnom,psexe,pville,ptel,pphoto);
    end
    ";
    
    $conn->exec("DROP PROCEDURE IF EXISTS insertionclient");
    $conn->exec($sql);
    
    echo "<h3 style='color:green;'>Procédure 'insertionclient' créée avec succès !</h3>";
    
} catch (Exception $e) {
    echo "<h3 style='color:red;'>Erreur : " . $e->getMessage() . "</h3>";
}

?>
