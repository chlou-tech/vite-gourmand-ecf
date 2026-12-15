<?php require __DIR__ . '/../layout/header.php'; ?>

<h1 class="page-title">Toutes les commandes</h1>

<div class="cards-container">

<?php foreach ($commandes as $commande): ?>

    <div class="card">

        <p><strong>Date :</strong> <?= htmlspecialchars($commande['date_commande']) ?></p>

        <p><strong>Menu :</strong> <?= htmlspecialchars($commande['titre']) ?></p>

        <p><strong>Personnes :</strong> <?= $commande['nb_personnes'] ?></p>

        <p><strong>Prix total :</strong> <?= number_format($commande['prix_total'], 2) ?> €</p>

        <p>
            <strong>Statut :</strong>
            <span class="badge <?= $commande['statut'] ?>">
                <?= Statut::label($commande['statut']) ?>
            </span>
        </p>

        <div class="status-actions">

        <?php
        // statut envoyé => [classe CSS du bouton, texte du bouton]
        $actions = [
            Statut::VALIDEE        => ['btn-validate', 'Valider'],
            Statut::EN_PREPARATION => ['btn-prepa',    'Préparation'],
            Statut::LIVREE         => ['btn-livree',   'Livrée'],
            Statut::ANNULEE        => ['btn-annule',   'Annuler'],
        ];
        foreach ($actions as $nouveauStatut => [$classe, $libelle]): ?>
            <form method="post" action="index.php?page=commande-update-statut">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= (int) $commande['id_commande'] ?>">
                <input type="hidden" name="statut" value="<?= $nouveauStatut ?>">
                <button type="submit" class="btn-status <?= $classe ?>"><?= $libelle ?></button>
            </form>
        <?php endforeach; ?>

        </div>


    </div>

<?php endforeach; ?>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
