<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voorraad</title>
    <link rel="stylesheet" href="css/style.css?v=3">
</head>
<body>
    <main class="container">
    <header class="page-header">
        <div>
            <p class="eyebrow">Voorraadbeheer</p>
            <h1>Voorraad</h1>
            <p class="subtitle">Beheer je producten en actuele voorraad.</p>
        </div>
        <a class="button" href="index.php?action=create">+ Nieuw item</a>
    </header>

    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>Naam</th><th>Categorie</th><th>Beschrijving</th><th>Hoeveelheid</th><th>Acties</th></tr>
        </thead>
        <tbody>
            <?php if (!$items): ?>
                <tr><td colspan="5" class="empty-state">Nog geen voorraaditems. Voeg je eerste item toe.</td></tr>
            <?php endif; ?>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="item-name"><?= htmlspecialchars($item['naam']) ?></td>
                    <td><span class="category"><?= htmlspecialchars($item['categorie']) ?></span></td>
                    <td class="description"><?= htmlspecialchars($item['korte_beschrijving']) ?></td>
                    <td><span class="quantity"><?= (int) $item['hoeveelheid'] ?></span></td>
                    <td>
                        <div class="row-actions">
                            <a class="edit-button" href="index.php?action=edit&id=<?= (int) $item['id'] ?>">Bewerken</a>
                            <a class="link-button" href="index.php?action=delete&id=<?= (int) $item['id'] ?>">Verwijderen</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    </main>
</body>
</html>