<?php require __DIR__ . '/layout/header.php'; ?>

<section>
    <h2>Contactez-nous</h2>

    <?php if (!empty($success)): ?>
        <p style="color:green;">Votre message a été envoyé avec succès.</p>
    <?php endif; ?>

    <?php foreach ($errors as $erreur): ?>
        <p style="color:#b00020;"><?= htmlspecialchars($erreur) ?></p>
    <?php endforeach; ?>

    <form method="post">
<?= csrfField() ?>

        <label>Titre :</label><br>
        <input type="text" name="titre" maxlength="150"
               value="<?= htmlspecialchars($old['titre']) ?>" required><br><br>

        <label>Description :</label><br>
        <textarea name="description" maxlength="5000" required><?= htmlspecialchars($old['description']) ?></textarea><br><br>

        <label>Votre email :</label><br>
        <input type="email" name="email" maxlength="150"
               value="<?= htmlspecialchars($old['email']) ?>" required><br><br>

        <button type="submit" class="btn">Envoyer</button>

    </form>

</section>

<?php require __DIR__ . '/layout/footer.php'; ?>
