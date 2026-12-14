<?php require __DIR__ . '/layout/header.php'; ?>

<section>

    <h2 class="page-title">Inscription</h2>

    <div class="auth-container">

        <form method="post" class="auth-form">
<?= csrfField() ?>

            <?php if (!empty($error)): ?>
                <p style="color:#b00020;"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <label>Nom :</label>
            <input type="text" name="nom" maxlength="100"
                   value="<?= htmlspecialchars($old['nom'] ?? '') ?>" required>

            <label>Prénom :</label>
            <input type="text" name="prenom" maxlength="100"
                   value="<?= htmlspecialchars($old['prenom'] ?? '') ?>" required>

            <label>Email :</label>
            <input type="email" name="email" maxlength="150"
                   value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>

            <label>Mot de passe :</label>
            <input type="password" name="password" minlength="10" required>
            <small>10 caractères minimum, avec une minuscule, une majuscule, un chiffre et un caractère spécial.</small>

            <label>Confirmer le mot de passe :</label>
            <input type="password" name="password_confirm" required>

            <button type="submit" class="btn">S’inscrire</button>

        </form>

    </div>

</section>

<?php require __DIR__ . '/layout/footer.php'; ?>
