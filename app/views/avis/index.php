<?php require __DIR__ . '/../layout/header.php'; ?>

<h1 class="page-title">Gestion des avis</h1>

<div class="cards-container">

<?php if (!empty($avis)): ?>

    <?php foreach ($avis as $unAvis): ?>

        <div class="card">

            <p>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <?= $i <= $unAvis['note'] ? "⭐" : "☆" ?>
                <?php endfor; ?>
            </p>

            <p>
                <?= htmlspecialchars($unAvis['commentaire']) ?>
            </p>

            <p>
                <strong>Statut :</strong>
                <span class="badge <?= $unAvis['valide'] ? 'validee' : 'en_attente' ?>">
                    <?= $unAvis['valide'] ? 'Validé' : 'En attente' ?>
                </span>
            </p>

            <?php if (!$unAvis['valide']): ?>
                <div class="dashboard-actions">
                    <form method="post" action="index.php?page=avis-validate">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $unAvis['id_avis'] ?>">
                        <input type="hidden" name="status" value="1">
                        <button type="submit" class="btn-primary">Valider</button>
                    </form>

                    <form method="post" action="index.php?page=avis-validate">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $unAvis['id_avis'] ?>">
                        <input type="hidden" name="status" value="0">
                        <button type="submit" class="btn-danger">Refuser</button>
                    </form>
                </div>
            <?php endif; ?>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p style="text-align:center;">Aucun avis disponible.</p>

<?php endif; ?>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
