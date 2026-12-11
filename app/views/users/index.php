<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="main-container">

    <h1 class="page-title">👥 Gestion des utilisateurs</h1>

    <a class="btn-primary" href="index.php?page=user-create">
        ➕ Nouvel utilisateur
    </a>

    <div class="card-grid">

        <?php foreach ($users as $user): ?>

            <div class="card user-card">

                <div class="user-header">
                    <h3>
                        <?= htmlspecialchars($user['prenom']) ?>
                        <?= htmlspecialchars($user['nom']) ?>
                    </h3>

                    <?php
                        $roleLabel = match($user['id_role']) {
                            1 => "Utilisateur",
                            2 => "Employé",
                            3 => "Administrateur"
                        };

                        $roleClass = match($user['id_role']) {
                            1 => "badge-user",
                            2 => "badge-employee",
                            3 => "badge-admin"
                        };
                    ?>

                    <span class="role-badge <?= $roleClass ?>">
                        <?= $roleLabel ?>
                    </span>
                </div>

                <p class="user-email">
                    <?= htmlspecialchars($user['email']) ?>
                </p>

                <div class="button-group">

                    <?php
                    // Un petit formulaire POST par action (un lien GET ne peut pas être protégé du CSRF)
                    $roles = [1 => 'Utilisateur', 2 => 'Employé', 3 => 'Admin'];
                    foreach ($roles as $roleId => $roleNom): ?>
                        <form method="post" action="index.php?page=user-update-role" class="inline-form">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int) $user['id_user'] ?>">
                            <input type="hidden" name="role" value="<?= $roleId ?>">
                            <button type="submit" class="btn-small"><?= $roleNom ?></button>
                        </form>
                    <?php endforeach; ?>

                    <form method="post" action="index.php?page=user-delete" class="inline-form"
                          onsubmit="return confirm('Supprimer cet utilisateur ?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $user['id_user'] ?>">
                        <button type="submit" class="btn-danger">Supprimer</button>
                    </form>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
