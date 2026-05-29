<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affichage des Clients</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            height: 100vh;
            padding: 0;
            overflow: hidden;
        }

        .container {
            width: 100vw;
            height: 100vh;
            margin: 0;
            background: white;
            border-radius: 0;
            box-shadow: none;
            padding: 30px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 32px;
        }

        .btn-group {
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        a, button {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: inline-block;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-delete {
            background: #ff4444;
            color: white;
            padding: 8px 16px;
            font-size: 12px;
            border-radius: 4px;
        }

        .btn-delete:hover {
            background: #cc0000;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            border: none;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e0e0e0;
        }

        tbody tr {
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background-color: #f5f5f5;
            transform: scale(1.01);
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 16px;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .edit-btn {
            background: #4CAF50;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
        }

        .edit-btn:hover {
            background: #45a049;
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

        .stats {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 10px 8px;
            }

            .btn-group {
                flex-direction: column;
            }

            a, button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Liste des Clients</h1>

        <div class="btn-group">
            <a href="formeInsertionClient.php" class="btn-add">➕ Ajouter un client</a>
        </div>

        <?php
        // Afficher les messages
        if (isset($_GET['message']) && $_GET['message'] === 'deleted') {
            echo '<div class="success">✓ Client supprimé avec succès !</div>';
        }
        if (isset($_GET['message']) && $_GET['message'] === 'inserted') {
            echo '<div class="success">✓ Client inséré avec succès !</div>';
        }
        if (isset($_GET['error'])) {
            echo '<div class="error">✗ Erreur : ' . htmlspecialchars($_GET['error']) . '</div>';
        }
        ?>

        <?php
        include("connexion.php");

        try {
            // Récupérer tous les clients
            $stmt = $conn->query("SELECT * FROM Clients ORDER BY CodeClient DESC");
            $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($clients) {
                echo '<div class="stats">Total : ' . count($clients) . ' client(s)</div>';
                echo '<div class="table-wrapper">';
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>#</th>';
                echo '<th>Nom</th>';
                echo '<th>Sexe</th>';
                echo '<th>Ville</th>';
                echo '<th>Téléphone</th>';
                echo '<th>Photo</th>';
                echo '<th>Actions</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                $i = 1;
                foreach ($clients as $client) {
                    echo '<tr>';
                    echo '<td>' . $i . '</td>';
                    echo '<td><strong>' . htmlspecialchars($client['Libelle']) . '</strong></td>';
                    echo '<td>' . htmlspecialchars($client['Sexe']) . '</td>';
                    echo '<td>' . htmlspecialchars($client['Adresse']) . '</td>';
                    echo '<td>' . htmlspecialchars($client['Tel']) . '</td>';
                    echo '<td>';
                    if (!empty($client['Photo'])) {
                        echo '<a href="photos/' . htmlspecialchars($client['Photo']) . '" target="_blank">' . htmlspecialchars($client['Photo']) . '</a>';
                    } else {
                        echo '<em>Aucune photo</em>';
                    }
                    echo '</td>';
                    echo '<td>';
                    echo '<div class="actions">';
                    echo '<a href="editerClient.php?id=' . $client['CodeClient'] . '" class="edit-btn">✏️ Éditer</a>';
                    echo '<a href="supprimerClient.php?id=' . $client['CodeClient'] . '" class="btn-delete" onclick="return confirm(\'Êtes-vous sûr ?\')" >🗑️ Supprimer</a>';
                    echo '</div>';
                    echo '</td>';
                    echo '</tr>';
                    $i++;
                }

                echo '</tbody>';
                echo '</table>';
                echo '</div>';
            } else {
                echo '<div class="no-data">';
                echo '<p>Aucun client trouvé dans la base de données.</p>';
                echo '<p><a href="formeInsertionClient.php" class="btn-add">Ajouter le premier client</a></p>';
                echo '</div>';
            }

        } catch (Exception $e) {
            echo '<div class="error">';
            echo '<strong>Erreur :</strong> ' . $e->getMessage();
            echo '</div>';
        }
        ?>

    </div>
</body>
</html>
