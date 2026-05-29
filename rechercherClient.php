<?php
require_once 'connexion.php';

$codeClient = trim($_GET['codeclient'] ?? '');
$message = '';
$client = null;

if ($codeClient !== '') {
    if (!ctype_digit($codeClient)) {
        $message = 'L’identifiant du client doit être un nombre entier.';
    } else {
        try {
            $stmt = $conn->prepare('SELECT * FROM Clients WHERE CodeClient = :codeclient');
            $stmt->bindParam(':codeclient', $codeClient, PDO::PARAM_INT);
            $stmt->execute();
            $client = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$client) {
                $message = 'Aucun client trouvé pour cet identifiant.';
            }
        } catch (Exception $e) {
            $message = 'Erreur lors de la recherche : ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rechercher un client</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff;
            color: #000;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 24px;
        }
        .page {
            width: 100%;
            max-width: 900px;
        }
        .card {
            border: 1px solid #000;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        h1 {
            margin: 0 0 14px;
            font-size: 24px;
            text-align: center;
        }
        form {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #000;
            border-radius: 6px;
            font-size: 14px;
        }
        input[type="submit"] {
            padding: 12px 18px;
            border: 1px solid #000;
            background: #000;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        input[type="submit"]:hover {
            background: #333;
        }
        .message {
            padding: 14px;
            border: 1px solid #000;
            border-radius: 6px;
            margin-bottom: 20px;
            background: #f8f8f8;
        }
        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #000;
            border-radius: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px 12px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #000;
            color: #fff;
        }
        tbody tr:nth-child(even) {
            background: #f4f4f4;
        }
        .note {
            margin-top: 12px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <h1>Recherche client</h1>
            <form method="get" action="rechercherClient.php">
                <div>
                    <label for="codeclient">Code client</label>
                    <input type="text" id="codeclient" name="codeclient" value="<?php echo htmlspecialchars($codeClient); ?>" placeholder="Ex: 1" required>
                </div>
                <div>
                    <input type="submit" value="Rechercher">
                </div>
            </form>
            <p class="note">La recherche se fait uniquement par identifiant client.</p>
        </div>

        <?php if ($message !== ''): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($client): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>CodeClient</th>
                            <th>Libellé</th>
                            <th>Sexe</th>
                            <th>Adresse</th>
                            <th>Téléphone</th>
                            <th>Photo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo htmlspecialchars($client['CodeClient']); ?></td>
                            <td><?php echo htmlspecialchars($client['Libelle']); ?></td>
                            <td><?php echo htmlspecialchars($client['Sexe']); ?></td>
                            <td><?php echo htmlspecialchars($client['Adresse']); ?></td>
                            <td><?php echo htmlspecialchars($client['Tel']); ?></td>
                            <td>
                                <?php if (!empty($client['Photo'])): ?>
                                    <?php $photoPath = 'photos/' . rawurlencode($client['Photo']); ?>
                                    <a href="<?php echo htmlspecialchars($photoPath); ?>" target="_blank">
                                        <img src="<?php echo htmlspecialchars($photoPath); ?>" alt="Photo du client" style="max-width:120px; max-height:120px; border:1px solid #000; border-radius:4px; object-fit:cover;">
                                    </a>
                                <?php else: ?>
                                    <em>Aucune photo</em>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
