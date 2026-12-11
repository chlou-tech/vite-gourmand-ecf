<?php require __DIR__ . '/../layout/header.php'; ?>

<h1 class="page-title">Laisser un avis</h1>

<div class="form-container">

    <?php if (!empty($error)): ?>
        <div style="color:#b00020; margin-bottom:1rem;">
            <p><?= htmlspecialchars($error) ?></p>
        </div>
    <?php endif; ?>

    <form method="post">
<?= csrfField() ?>

        <label>Note</label>
        <select name="note" required>
            <option value="">Choisir une note</option>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>" <?= (string) $i === (string) $old['note'] ? 'selected' : '' ?>>
                    <?= $i ?> <?= str_repeat('⭐', $i) ?>
                </option>
            <?php endfor; ?>
        </select>

        <label>Commentaire</label>
        <textarea name="commentaire" rows="4" required><?= htmlspecialchars($old['commentaire']) ?></textarea>

        <button type="submit" class="btn-primary">
            Envoyer l’avis
        </button>

    </form>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
