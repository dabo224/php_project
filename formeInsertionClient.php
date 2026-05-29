<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'insertion des clients</title>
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

        form {
            width: 100%;
        }

        fieldset {
            border: none;
            padding: 0;
        }

        legend {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            width: 100%;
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

        input[type="text"]:hover,
        select:hover {
            border-color: #667eea;
        }

        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }

        input[type="submit"],
        input[type="reset"] {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: capitalize;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        input[type="submit"]:active {
            transform: translateY(0);
        }

        input[type="reset"] {
            background: #f0f0f0;
            color: #333;
            border: 2px solid #e0e0e0;
        }

        input[type="reset"]:hover {
            background: #e0e0e0;
            border-color: #999;
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
            }

            legend {
                font-size: 24px;
                margin-bottom: 20px;
            }

            .button-group {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="traitementclient.php" method="post" enctype="multipart/form-data">
            <fieldset>
                <legend>Insérer un client</legend>

                <?php
                if (isset($_GET['error'])) {
                    echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #f5c6cb;">';
                    echo '✗ Erreur : ' . htmlspecialchars($_GET['error']);
                    echo '</div>';
                }
                ?>

                <div class="form-group">
                    <label for="Libelle">Libellé</label>
                    <input type="text" name="Libelle" id="Libelle" placeholder="Entrez le libellé" required>
                </div>

                <div class="form-group">
                    <label for="Sexe">Sexe</label>
                    <select name="Sexe" id="Sexe" required>
                        <option value="">-- Sélectionnez --</option>
                        <option value="Homme">Homme</option>
                        <option value="Femme">Femme</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="Adresse">Adresse</label>
                    <input type="text" name="Adresse" id="Adresse" placeholder="Entrez l'adresse" required>
                </div>

                <div class="form-group">
                    <label for="Tel">Téléphone</label>
                    <input type="text" name="Tel" id="Tel" placeholder="Entrez le numéro de téléphone" required>
                </div>

                <div class="form-group">
                    <label for="Photo">Photo</label>
                    <input type="file" name="Photo" id="Photo" accept="image/jpeg,image/jpg,image/png" placeholder="Sélectionnez une photo (JPG ou PNG)">
                </div>

                <div class="button-group">
                    <input type="submit" name="submit" id="submit" value="Insérer">
                    <input type="reset" name="reset" id="reset" value="Annuler">
                </div>

            </fieldset>
        </form>
    </div>
</body>
</html>