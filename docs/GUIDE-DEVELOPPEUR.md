# Guide développeur

Ce guide s'adresse à une personne qui découvre le code et veut le comprendre ou le faire évoluer.
Pour l'installation, voir le [README](../README.md).

## 1. Le trajet d'une requête

Exemple : un client ouvre `index.php?page=mes-commandes`.

1. **`public/index.php`** démarre la session, vérifie le jeton CSRF si c'est un envoi de formulaire (POST), puis cherche `mes-commandes` dans la table `$routes`.
2. La ligne trouvée est `'mes-commandes' => [CommandeController::class, 'mesCommandes', Role::CLIENT]`. Le routeur vérifie que la personne est connectée (`Role::CLIENT`).
3. Il crée un `CommandeController` et appelle sa méthode `mesCommandes()`.
4. Le contrôleur demande les données au **modèle** (`Commande::getByUser()`), qui exécute la requête SQL.
5. Le contrôleur affiche la **vue** `app/views/commandes/mes_commandes.php` avec ces données.

## 2. Qui fait quoi

| Couche | Dossier | Elle fait | Elle ne fait **pas** |
| ------ | ------- | --------- | -------------------- |
| Routeur | `public/index.php` | Associer une adresse à un contrôleur et vérifier le rôle | De logique métier |
| Contrôleur | `app/controllers/` | Lire la demande, valider, appeler les modèles, choisir la vue | Écrire du SQL |
| Modèle | `app/models/` | Les requêtes SQL (toujours préparées) | Afficher du HTML |
| Vue | `app/views/` | Afficher les données en HTML | Écrire du SQL ou décider des droits |
| Helpers | `app/helpers/` | Outils partagés (`auth.php`, `csrf.php`, `Role`, `Statut`) | |

## 3. Conventions de code

- **Un fichier = une classe**, et le fichier porte le nom de la classe (`CommandeController.php`). C'est ce qui permet le chargement automatique des classes.
- Classes en `PascalCase`, méthodes et variables en `camelCase`, colonnes SQL en `snake_case`.
- Vocabulaire métier en français (`commande`, `plat`, `avis`), termes techniques courants en anglais (`create`, `update`, `validate`).
- **Pas de nombres ni de textes « magiques »** : écrire `Role::ADMIN` et `Statut::LIVREE`, pas `3` ni `'livree'`.
- Les méthodes d'un contrôleur sont courtes : si une méthode dépasse une trentaine de lignes, en extraire des méthodes privées (voir `validateOrder()` dans `CommandeController`).
- Un commentaire explique **pourquoi** on fait quelque chose, pas ce que dit déjà le code.

## 4. Les pages et les droits d'accès

La source de vérité est la table `$routes` de `public/index.php`. Résumé :

| Rôle minimum | Pages |
| ------------ | ----- |
| Public | `home`, `login`, `register`, `logout`, `menus`, `menu`, `plats`, `contact`, `mentions-legales`, `cgv` |
| Client (`Role::CLIENT`) | `commande-create`, `mes-commandes`, `commande-annuler`, `avis-create` |
| Employé (`Role::EMPLOYE`) | `employe`, `all-commandes`, `commande-update-statut`, `all-avis`, `avis-validate`, `menu-create`, `plat-create` |
| Administrateur (`Role::ADMIN`) | `admin`, `users`, `user-create`, `user-update-role`, `user-delete`, `stats` |

Un rôle plus élevé peut tout ce que peut un rôle plus bas : un administrateur passe les contrôles « employé » et « client ».

## 5. Recette : ajouter une page

Exemple : une page « mes avis » réservée aux clients.

**1. Le modèle** (`app/models/Avis.php`) : une méthode, avec une requête préparée.

```php
public function getByUser(int $idUser): array
{
    $stmt = $this->pdo->prepare("
        SELECT a.* FROM avis a
        JOIN commande c ON c.id_commande = a.id_commande
        WHERE c.id_user = :id_user
    ");
    $stmt->execute(['id_user' => $idUser]);

    return $stmt->fetchAll();
}
```

**2. Le contrôleur** (`app/controllers/AvisController.php`) : une méthode.

```php
public function mesAvis()
{
    requireLogin();

    $avis = $this->avisModel->getByUser($_SESSION['user']['id']);
    require __DIR__ . '/../views/avis/mes_avis.php';
}
```

**3. La vue** (`app/views/avis/mes_avis.php`) : du HTML, avec **toutes** les données échappées.

```php
<?php require __DIR__ . '/../layout/header.php'; ?>

<?php foreach ($avis as $unAvis): ?>
    <p><?= (int) $unAvis['note'] ?>/5 : <?= htmlspecialchars($unAvis['commentaire']) ?></p>
<?php endforeach; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>
```

**4. La route** (`public/index.php`) : une ligne dans `$routes`.

```php
'mes-avis' => [AvisController::class, 'mesAvis', Role::CLIENT],
```

La page est accessible sur `index.php?page=mes-avis`. Pour la faire apparaître dans le menu, ajouter un lien dans `app/views/layout/header.php`.

## 6. Recette : ajouter une action qui modifie des données

Une action qui modifie ou supprime quelque chose ne doit **jamais** être un simple lien. Elle passe par un formulaire POST avec le jeton CSRF :

```php
<form method="post" action="index.php?page=commande-annuler">
    <?= csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $commande['id_commande'] ?>">
    <button type="submit">Annuler</button>
</form>
```

Et la première ligne du contrôleur correspondant doit être `requirePost();` (en plus du contrôle de rôle).

## 7. Recette : ajouter un rôle ou un statut

- **Statut de commande** : ajouter une constante et son libellé dans `app/helpers/Statut.php`. La liste des statuts valides et les textes affichés se mettent à jour partout.
- **Rôle** : ajouter une constante, un libellé et une classe de badge dans `app/helpers/Role.php`, puis ajouter la ligne correspondante dans la table `role` de la base.

## 8. Liste de contrôle avant un commit

- [ ] Aucune donnée affichée sans `htmlspecialchars()` (ou conversion `(int)` pour un nombre).
- [ ] Tout formulaire POST contient `<?= csrfField() ?>`.
- [ ] Toute action qui modifie des données est en POST et commence par `requirePost()`.
- [ ] Toute requête SQL est préparée (jamais de variable collée dans la requête).
- [ ] La route a le bon rôle minimum dans `$routes`.
- [ ] Aucun mot de passe, clé ou identifiant dans le code (seulement des variables d'environnement).
- [ ] Les pages touchées ont été testées dans le navigateur, avec le bon rôle **et** avec un rôle trop bas (qui doit être refusé).
