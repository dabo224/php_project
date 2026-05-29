<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            color: #000;
            font-family: Arial, sans-serif;
        }
        .container {
            width: 100%;
            max-width: 420px;
            padding: 24px;
            border: 1px solid #000;
            border-radius: 8px;
            box-sizing: border-box;
        }
        h1 {
            margin: 0 0 18px;
            font-size: 24px;
            letter-spacing: 0.02em;
            text-align: center;
        }
        .description {
            margin: 0 0 24px;
            font-size: 14px;
            line-height: 1.6;
            text-align: center;
        }
        .links {
            display: grid;
            gap: 12px;
        }
        .links a {
            display: block;
            text-decoration: none;
            color: #000;
            border: 1px solid #000;
            padding: 14px 16px;
            border-radius: 6px;
            transition: background 0.2s ease, color 0.2s ease;
            text-align: center;
            font-weight: 600;
        }
        .links a:hover {
            background: #000;
            color: #fff;
        }
        .note {
            margin-top: 20px;
            font-size: 12px;
            color: #333;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestion des comptes</h1>
        <p class="description">Accédez rapidement aux formulaires pour ajouter, modifier ou supprimer un compte.</p>
        <div class="links">
            <a href="formulaireInsertionCompte.php">Ajouter un compte</a>
            <a href="editerCompte.php">Modifier le code client d'un compte</a>
            <a href="deleteCompte.php">Supprimer un compte</a>
            <a href="formeInsertionClient.php">Ajouter un client</a>
            <a href="affichageClients.php">Voir les clients</a>
            <a href="rechercherClient.php">Rechercher un client</a>
        </div>
    </div>
</body>
</html>
