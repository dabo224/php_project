<?php
require_once 'connexion.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numcompte = trim($_POST['numcompte'] ?? '');

    if ($numcompte === '') {
        $message = 'Veuillez saisir le numéro de compte.';
    } else {
        // Vérifier si le compte existe
        $check = $conn->prepare('SELECT numcompte FROM Comptes WHERE numcompte = :numcompte');
        $check->bindParam(':numcompte', $numcompte);
        $check->execute();
        $exists = $check->fetch(PDO::FETCH_ASSOC);

        if (!$exists) {
            $message = 'Compte introuvable pour ce numéro.';
        } else {
            $del = $conn->prepare('DELETE FROM Comptes WHERE numcompte = :numcompte');
            $del->bindParam(':numcompte', $numcompte);

            if ($del->execute()) {
                if ($del->rowCount() > 0) {
                    $message = 'Compte supprimé avec succès.';
                } else {
                    $message = 'Aucune ligne supprimée.';
                }
            } else {
                $message = 'Erreur lors de la suppression du compte.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer un compte</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f7f7f7; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; }
        .card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 4px 14px rgba(0,0,0,0.08); width:340px; }
        h1 { font-size:18px; text-align:center; margin:0 0 12px; }
        .field { margin-bottom:12px; }
        label { display:block; margin-bottom:6px; color:#333; font-size:13px; }
        input[type="text"] { width:100%; padding:10px; border:1px solid #ccc; border-radius:4px; }
        input[type="submit"] { width:100%; padding:10px; background:#d9534f; color:#fff; border:none; border-radius:4px; cursor:pointer; font-weight:bold; }
        input[type="submit"]:hover { background:#c9302c; }
        .message { margin-bottom:12px; padding:10px; border-radius:4px; font-size:14px; }
        .success { background:#e6ffed; color:#1f7a35; border:1px solid #c7f0d4; }
        .error { background:#ffe6e6; color:#a12020; border:1px solid #f4c6c6; }
    </style>
    <script>
        function confirmDelete() {
            return confirm('Confirmer la suppression de ce compte ?');
        }
    </script>
</head>
<body>
    <div class="card">
        <h1>Supprimer un compte</h1>
        <?php if ($message !== ''): ?>
            <div class="message <?php echo (strpos($message,'succès')!==false)?'success':'error'; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post" action="deleteCompte.php" onsubmit="return confirmDelete();">
            <div class="field">
                <label for="numcompte">Numéro de compte</label>
                <input type="text" id="numcompte" name="numcompte" placeholder="Entrez le numéro de compte" required maxlength="12">
            </div>
            <input type="submit" value="Supprimer">
        </form>
    </div>
</body>
</html>
