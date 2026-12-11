<?php require __DIR__ . '/../layout/header.php'; ?>

<h1 class="page-title">Créer une commande</h1>

<div class="form-container">

    <?php if (!empty($errors)): ?>
        <div style="color:#b00020; margin-bottom:1rem;">
            <?php foreach ($errors as $erreur): ?>
                <p><?= htmlspecialchars($erreur) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">
<?= csrfField() ?>

        <label>Choisir un menu</label>
        <select name="id_menu" required>
            <?php foreach ($menus as $menu): ?>
                <option value="<?= (int) $menu['id_menu'] ?>"
                    <?= (string) $menu['id_menu'] === (string) $old['id_menu'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($menu['titre']) ?> - <?= number_format($menu['prix_base'], 2) ?> €
                </option>
            <?php endforeach; ?>
        </select>

        <label>Date de prestation</label>
        <input type="date" name="date_prestation" min="<?= date('Y-m-d') ?>"
               value="<?= htmlspecialchars($old['date_prestation']) ?>" required>

        <label>Heure de livraison</label>
        <input type="time" name="heure_livraison"
               value="<?= htmlspecialchars($old['heure_livraison']) ?>">

        <label>Adresse de livraison</label>
        <textarea name="adresse_livraison" required><?= htmlspecialchars($old['adresse_livraison']) ?></textarea>

        <label>Nombre de personnes</label>
        <input type="number" name="nb_personnes" min="1"
               value="<?= htmlspecialchars($old['nb_personnes']) ?>" required>

        <button type="submit" class="btn-primary">Valider la commande</button>

    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
