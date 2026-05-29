<?php
require_once 'connexion.php';

$message = '';
$numcompte = '';
$currentCodeClient = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numcompte = trim($_POST['numcompte'] ?? '');
    $codeclient = trim($_POST['codeclient'] ?? '');

    if ($numcompte === '' || $codeclient === '') {
        $message = 'Veuillez renseigner le numéro de compte et le code client.';
    } elseif (!ctype_digit($codeclient)) {
        $message = 'Le code client doit être un nombre entier.';
    } else {
        $selectStmt = $conn->prepare('SELECT CodeClient FROM Comptes WHERE numcompte = :numcompte');
        $selectStmt->bindParam(':numcompte', $numcompte);
        $selectStmt->execute();
        $compte = $selectStmt->fetch(PDO::FETCH_ASSOC);

        if (!$compte) {
            $message = 'Compte introuvable pour ce numéro.';
        } else {
            $updateStmt = $conn->prepare('UPDATE Comptes SET CodeClient = :codeclient WHERE numcompte = :numcompte');
            $updateStmt->bindParam(':codeclient', $codeclient, PDO::PARAM_INT);
            $updateStmt->bindParam(':numcompte', $numcompte);

            if ($updateStmt->execute()) {
                $message = 'Le compte a été modifié avec succès.';
                $currentCodeClient = $codeclient;
            } else {
                $message = 'Une erreur est survenue lors de la mise à jour.';
                $currentCodeClient = $compte['CodeClient'];
            }
        }
    }
} else {
    $numcompte = trim($_GET['numcompte'] ?? '');
    if ($numcompte !== '') {
        $selectStmt = $conn->prepare('SELECT CodeClient FROM Comptes WHERE numcompte = :numcompte');
        $selectStmt->bindParam(':numcompte', $numcompte);
        $selectStmt->execute();
        $compte = $selectStmt->fetch(PDO::FETCH_ASSOC);
        if ($compte) {
            $currentCodeClient = $compte['CodeClient'];
        } else {
            $message = 'Compte introuvable pour ce numéro.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un compte</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 20px 24px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 320px;
        }
        h1 {
            font-size: 18px;
            margin: 0 0 16px;
            text-align: center;
        }
        .field {
            margin-bottom: 14px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            color: #333;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px 12px;
            border: none;
            border-radius: 4px;
            background: #007acc;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #005fa3;
        }
        .message {
            margin-bottom: 12px;
            padding: 10px 12px;
            border-radius: 4px;
            background: #eef9ff;
            color: #045d8c;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Modifier un compte</h1>
        <?php if ($message !== ''): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post" action="editerCompte.php">
            <div class="field">
                <label for="numcompte">Numéro de compte</label>
                <input type="text" id="numcompte" name="numcompte" value="<?php echo htmlspecialchars($numcompte); ?>" required <?php echo $numcompte !== '' ? 'readonly' : ''; ?>>
            </div>
            <div class="field">
                <label for="codeclient">Nouveau Code Client</label>
                <input type="number" id="codeclient" name="codeclient" placeholder="Nouveau code client" required value="<?php echo htmlspecialchars($currentCodeClient); ?>" min="1" step="1">
            </div>
            <input type="submit" value="Mettre à jour">
        </form>
    </div>
</body>
</html>
