<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éditer un client</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
            text-transform: capitalize;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }

        input[type="submit"],
        .btn-back {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-back {
            background: #f0f0f0;
            color: #333;
            border: 2px solid #e0e0e0;
        }

        .btn-back:hover {
            background: #e0e0e0;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Éditer un client</h1>

        <?php
        include("connexion.php");

        if (!isset($_GET['id']) || empty($_GET['id'])) {
            echo '<div class="error">Erreur : ID du client non fourni.</div>';
            echo '<a href="affichageClients.php" class="btn-back">← Retour</a>';
            exit;
        }

        $id = $_GET['id'];

        try {
            $stmt = $conn->prepare("SELECT * FROM Clients WHERE CodeClient = ?");
            $stmt->execute([$id]);
            $client = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$client) {
                echo '<div class="error">Erreur : Client non trouvé.</div>';
                echo '<a href="affichageClients.php" class="btn-back">← Retour</a>';
                exit;
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nom = $_POST['Libelle'] ?? '';
                $sexe = $_POST['Sexe'] ?? '';
                $ville = $_POST['Adresse'] ?? '';
                $tel = $_POST['Tel'] ?? '';
                $photo = $_POST['Photo'] ?? '';

                if (empty($nom) || empty($sexe) || empty($ville) || empty($tel)) {
                    echo '<div class="error">Erreur : Tous les champs sont obligatoires.</div>';
                } else {
                    try {
                        $updateStmt = $conn->prepare("UPDATE Clients SET Libelle = ?, Sexe = ?, Adresse = ?, Tel = ?, Photo = ? WHERE CodeClient = ?");
                        $updateStmt->execute([$nom, $sexe, $ville, $tel, $photo, $id]);
                        echo '<div class="success">Client mis à jour avec succès ! <a href="affichageClients.php">Retour à la liste</a></div>';
                        exit;
                    } catch (Exception $e) {
                        echo '<div class="error">Erreur lors de la mise à jour : ' . $e->getMessage() . '</div>';
                    }
                }
            }
        ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="Libelle">Libellé</label>
                <input type="text" name="Libelle" id="Libelle" value="<?php echo htmlspecialchars($client['Libelle']); ?>" required>
            </div>

            <div class="form-group">
                <label for="Sexe">Sexe</label>
                <select name="Sexe" id="Sexe" required>
                    <option value="">-- Sélectionnez --</option>
                    <option value="Homme" <?php echo $client['Sexe'] === 'Homme' ? 'selected' : ''; ?>>Homme</option>
                    <option value="Femme" <?php echo $client['Sexe'] === 'Femme' ? 'selected' : ''; ?>>Femme</option>
                </select>
            </div>

            <div class="form-group">
                <label for="Adresse">Adresse (Ville)</label>
                <input type="text" name="Adresse" id="Adresse" value="<?php echo htmlspecialchars($client['Adresse']); ?>" required>
            </div>

            <div class="form-group">
                <label for="Tel">Téléphone</label>
                <input type="text" name="Tel" id="Tel" value="<?php echo htmlspecialchars($client['Tel']); ?>" required>
            </div>

            <div class="form-group">
                <label for="Photo">Photo</label>
                <input type="text" name="Photo" id="Photo" value="<?php echo htmlspecialchars($client['Photo']); ?>">
            </div>

            <div class="button-group">
                <input type="submit" value="Mettre à jour">
                <a href="affichageClients.php" class="btn-back">Annuler</a>
            </div>
        </form>

        <?php
        } catch (Exception $e) {
            echo '<div class="error">Erreur : ' . $e->getMessage() . '</div>';
            echo '<a href="affichageClients.php" class="btn-back">← Retour</a>';
        }
        ?>
    </div>
</body>
</html>
