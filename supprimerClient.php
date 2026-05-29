<?php
include("connexion.php");

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: affichageClients.php");
    exit;
}

$id = $_GET['id'];

try {
    // Préparer et exécuter la suppression
    $stmt = $conn->prepare("DELETE FROM clients WHERE codeclient = ?");
    $stmt->execute([$id]);
    
    // Rediriger vers la page d'affichage
    header("Location: affichageClients.php?message=deleted");
    exit;
} catch (Exception $e) {
    header("Location: affichageClients.php?error=" . urlencode($e->getMessage()));
    exit;
}
?>
