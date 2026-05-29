<?php
include("connexion.php");

try {
    // Les variables 
    $libelle = $_POST['Libelle'];
    $sexe = $_POST['Sexe'];
    $adresse = $_POST['Adresse'];
    $tel = $_POST['Tel'];
    $photo = "";

    // Gestion de l'upload de la photo
    if (isset($_FILES['Photo']) && $_FILES['Photo']['error'] == 0) {
        // Créer le dossier photos s'il n'existe pas
        if (!is_dir('photos')) {
            mkdir('photos', 0755);
        }

        // Récupérer les infos du fichier
        $fileName = $_FILES['Photo']['name'];
        $fileTmp = $_FILES['Photo']['tmp_name'];
        $fileSize = $_FILES['Photo']['size'];
        $fileType = $_FILES['Photo']['type'];

        // Valider le type de fichier
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($fileType, $allowedTypes)) {
            throw new Exception("Format de fichier non autorisé. Veuillez utiliser JPG ou PNG.");
        }

        // Valider la taille (max 5MB)
        if ($fileSize > 5 * 1024 * 1024) {
            throw new Exception("Le fichier est trop volumineux (max 5MB).");
        }

        // Générer un nom unique pour le fichier (plus court)
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = uniqid('photo_') . '.' . $ext;
        $uploadPath = 'photos/' . $newFileName;

        // Déplacer le fichier
        if (move_uploaded_file($fileTmp, $uploadPath)) {
            $photo = $newFileName;
        } else {
            throw new Exception("Erreur lors du téléversement du fichier.");
        }
    }

    // Appel de la procédure d'insertion des clients avec prepared statement
    $stmt = $conn->prepare("CALL insertionclient(?, ?, ?, ?, ?)");
    $stmt->execute([$libelle, $sexe, $adresse, $tel, $photo]);

    // Redirection vers la page d'affichage des clients
    header("Location: affichageClients.php?message=inserted");
    exit;
} catch (Exception $e) {
    // Redirection avec message d'erreur
    header("Location: formeInsertionClient.php?error=" . urlencode($e->getMessage()));
    exit;
}
?>