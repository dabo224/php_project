<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un compte</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .form-card {
            width: 100%;
            max-width: 380px;
            background: #ffffff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }
        h1 {
            margin-bottom: 18px;
            font-size: 22px;
            color: #333;
            text-align: center;
        }
        .field {
            margin-bottom: 16px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #555;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }
        input[type="submit"],
        input[type="reset"] {
            width: 100%;
            padding: 10px 12px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }
        input[type="submit"] {
            background: #1a73e8;
            color: white;
        }
        input[type="submit"]:hover {
            background: #1666c1;
        }
        input[type="reset"] {
            background: #e0e0e0;
            color: #333;
        }
        .message {
            margin-bottom: 16px;
            padding: 12px;
            border-radius: 6px;
            font-size: 14px;
        }
        .success {
            background: #e6ffed;
            color: #1f7a35;
            border: 1px solid #c7f0d4;
        }
        .error {
            background: #ffe6e6;
            color: #a12020;
            border: 1px solid #f4c6c6;
        }
    </style>
</head>
<body>
    <div class="form-card">
        <h1>Ajouter un compte</h1>
        <?php if (isset($_GET['message'])): ?>
            <div class="message success"><?php echo htmlspecialchars($_GET['message']); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="message error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
        <form action="traitementCompte.php" method="post">
            <div class="field">
                <label for="numcompte">Numéro de compte</label>
                <input type="text" id="numcompte" name="numcompte" placeholder="Ex: 123456789012" required maxlength="12">
            </div>
            <div class="field">
                <label for="codeclient">Code client</label>
                <input type="text" id="codeclient" name="codeclient" placeholder="Entrez le code client" required>
            </div>
            <div class="actions">
                <input type="reset" value="Annuler">
                <input type="submit" value="Ajouter">
            </div>
        </form>
    </div>
</body>
</html>
