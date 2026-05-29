<?php
require_once 'connexion.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Méthode non autorisée.');
    }

    $numcompte = trim($_POST['numcompte'] ?? '');
    $codeclient = trim($_POST['codeclient'] ?? '');

    if ($numcompte === '' || $codeclient === '') {
        throw new Exception('Le numéro de compte et le code client sont requis.');
    }

    // Vérifier la longueur du numéro de compte
    if (strlen($numcompte) > 12) {
        throw new Exception('Le numéro de compte ne doit pas dépasser 12 caractères.');
    }

    // Insérer le compte
    $stmt = $conn->prepare('INSERT INTO Comptes (numcompte, CodeClient) VALUES (:numcompte, :codeclient)');
    $stmt->bindParam(':numcompte', $numcompte);
    $stmt->bindParam(':codeclient', $codeclient, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: formulaireInsertionCompte.php?message=' . urlencode('Compte ajouté avec succès.'));
    exit;
} catch (Exception $e) {
    header('Location: formulaireInsertionCompte.php?error=' . urlencode($e->getMessage()));
    exit;
}
