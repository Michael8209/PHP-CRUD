<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Item verwijderen</title>
    <link rel="stylesheet" href="css/style.css?v=3">
</head>
<body>
    <main class="container form-container">
    <h1>Item verwijderen</h1>

    <p>Weet je zeker dat je <strong><?= htmlspecialchars($item['naam']) ?></strong> wilt verwijderen?</p>

    <form action="index.php?action=destroy" method="post">
        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
        <div class="form-actions">
            <button type="submit" class="button-danger">Ja, verwijderen</button>
            <a href="index.php?action=index">Annuleren</a>
        </div>
    </form>
    </main>
</body>
</html>
