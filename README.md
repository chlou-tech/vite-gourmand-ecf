# 🍽️ Vite & Gourmand – Application de gestion traiteur

👉 **Application en ligne : https://vite-gourmand-ecf-production-d709.up.railway.app/**

## Présentation

**Vite & Gourmand** est une application web en **PHP (architecture MVC)** qui permet de gérer une entreprise de traiteur : présentation des menus et des plats, prise de commandes, avis clients et administration.

Projet réalisé dans le cadre d'un **ECF** (Évaluation en Cours de Formation).

L'application distingue trois rôles : 👤 **Client**, 👨‍🍳 **Employé** et 👑 **Administrateur**.

## Comptes de démonstration

Ces comptes sont créés par le script `sql/insert_data.sql`.

| Rôle          | Email             | Mot de passe |
| ------------- | ----------------- | ------------ |
| 👑 Admin      | admin@test.fr     | test123      |
| 👨‍🍳 Employé   | employe@test.fr   | employe123   |
| 👤 Client     | user@test.fr      | user123      |

> Ce sont des comptes de test : ils ne doivent pas exister sur un site réellement ouvert au public.

## Fonctionnalités

| Rôle | Ce qu'il peut faire |
| ---- | ------------------- |
| 👀 **Visiteur** | Consulter les menus, les plats et les avis validés · écrire via le formulaire de contact · s'inscrire et se connecter |
| 👤 **Client** | Tout ce que peut faire un visiteur, plus : passer une commande · consulter et annuler ses commandes en attente · déposer un avis sur une commande livrée |
| 👨‍🍳 **Employé** | Gérer les commandes (changer leur statut) · valider ou refuser les avis · créer des menus et des plats |
| 👑 **Administrateur** | Tout ce que fait un employé, plus : gérer les utilisateurs (créer, changer le rôle, supprimer) · consulter les statistiques (nombre d'utilisateurs, chiffre d'affaires, commandes par statut) |

## Stack technique

- **Front-end** : HTML5, CSS3
- **Back-end** : PHP 8.2, architecture MVC
- **Base de données** : MySQL, accès via PDO
- **Conteneurisation** : Docker
- **Déploiement** : Railway
- **Versionnement** : Git / GitHub

## Comment l'application fonctionne

Toutes les pages passent par **un seul fichier** : `public/index.php`. Il lit le paramètre `?page=...` de l'adresse, vérifie que la personne a le droit d'y accéder, puis confie le travail à un contrôleur.

```mermaid
flowchart LR
    N["Navigateur<br/>?page=menus"] --> R["public/index.php<br/>(routeur)"]
    R -->|"vérifie le rôle"| C["Contrôleur<br/>app/controllers"]
    C -->|"demande les données"| M["Modèle<br/>app/models"]
    M -->|"requêtes SQL (PDO)"| DB[("MySQL")]
    C -->|"choisit l'affichage"| V["Vue<br/>app/views"]
    V -->|"page HTML"| N
```

Chaque couche a un rôle précis :

- le **contrôleur** reçoit la demande, vérifie les données, appelle les modèles et choisit la vue ;
- le **modèle** est le seul endroit qui contient du SQL ;
- la **vue** ne fait qu'afficher du HTML (et échappe toujours les données affichées).

## Structure du projet

```
app/
├── controllers/   Un contrôleur par thème (AuthController, CommandeController, MenuController...)
├── models/        Accès à la base de données (User, Commande, Menu, Plat, Avis...)
├── views/         Pages HTML, rangées par thème (layout/ contient l'en-tête et le pied de page)
└── helpers/       Outils partagés : auth.php (droits d'accès), csrf.php (sécurité des formulaires),
                   Role.php et Statut.php (rôles et statuts nommés)
config/            Connexion à la base de données (database.php)
public/            Seul dossier accessible depuis le navigateur : index.php, css/, images/
sql/               create_tables.sql (structure) et insert_data.sql (données de démonstration)
docs/              Documentation technique, manuel d'utilisation, charte graphique, guide développeur
```

👉 Pour modifier ou enrichir le code (ajouter une page, un rôle, un statut...), voir le **[guide développeur](docs/GUIDE-DEVELOPPEUR.md)**.

## Installation en local

### 1. Récupérer le projet

```bash
git clone https://github.com/chlou-tech/vite-gourmand-ecf.git
cd vite-gourmand-ecf
```

### 2. Configurer la connexion à la base

Copier `.env.example` en `.env`, puis adapter les valeurs :

```
DB_HOST=localhost
DB_NAME=vite_gourmand
DB_USER=root
DB_PASS=
```

Le fichier `.env` n'est jamais envoyé sur GitHub.

### 3. Créer la base

Créer une base `vite_gourmand` (interclassement `utf8mb4_general_ci`), puis importer **dans cet ordre** (avec phpMyAdmin par exemple) :

1. `sql/create_tables.sql` : la structure ;
2. `sql/insert_data.sql` : les données de démonstration.

### 4. Lancer le site

Avec le serveur intégré de PHP (le plus simple) :

```bash
php -S localhost:8000 -t public
```

puis ouvrir http://localhost:8000. Avec XAMPP, placer le projet dans `htdocs/` et ouvrir `http://localhost/<nom-du-dossier>/public/index.php?page=home`.

## Lancement avec Docker

Prérequis : Docker et Docker Compose.

```bash
docker compose up -d
```

Le site est disponible sur http://localhost:8000. À la première création, la base est **remplie automatiquement** avec les deux scripts du dossier `sql/`.

```bash
docker compose down        # arrêter les conteneurs
docker compose down -v     # tout réinitialiser, y compris la base (elle sera recréée au prochain lancement)
```

> Le serveur intégré de PHP utilisé dans le conteneur convient au développement et à la démonstration ; pour un site à fort trafic, on utiliserait Apache ou Nginx avec PHP-FPM.

## Déploiement (Railway)

L'application est déployée sur Railway avec un service web (construit depuis le `Dockerfile`) et un service MySQL.

1. Connecter le dépôt GitHub à Railway.
2. Ajouter un service MySQL.
3. Dans les variables du **service web**, définir :

   | Variable | Valeur |
   | -------- | ------ |
   | `DB_HOST` | `mysql.railway.internal` |
   | `DB_NAME` | `railway` |
   | `DB_USER` | `root` |
   | `DB_PASS` | le mot de passe du service MySQL |

4. Lancer le déploiement.
5. À la première installation, importer `sql/create_tables.sql` puis `sql/insert_data.sql` dans le service MySQL (avec un client MySQL ou l'onglet « Data » de Railway).

> Les identifiants ne sont **jamais** écrits dans le code ni dans ce fichier : ils viennent des variables d'environnement.

## Sécurité

- Requêtes SQL **préparées** (PDO) : protection contre les injections SQL.
- Mots de passe **hachés** (`password_hash`) et règle de robustesse à l'inscription (10 caractères minimum, majuscule, minuscule, chiffre, caractère spécial).
- **Jeton CSRF** dans tous les formulaires, vérifié à chaque envoi.
- Actions sensibles (changer un rôle, supprimer, annuler, valider...) acceptées **uniquement en POST**.
- Sessions : cookie `HttpOnly` et `SameSite`, nouvel identifiant à la connexion.
- Données affichées **échappées** (`htmlspecialchars`) contre les failles XSS.
- **Contrôle des droits** à deux niveaux : dans la table des routes et dans les contrôleurs.
- Formulaire de contact protégé contre l'injection d'en-têtes d'e-mail.
- Identifiants de base de données dans des variables d'environnement.

## Limites connues et pistes d'amélioration

- L'envoi d'e-mails utilise la fonction `mail()` de PHP, qui ne fonctionne pas sans serveur mail. Un service SMTP (avec PHPMailer par exemple) serait nécessaire en production.
- Pas de tests automatisés ni d'intégration continue pour l'instant.
- `config/mail.php`, `config/mongo.php` et `data/avis.json` ne sont pas utilisés actuellement.

## Gestion Git

- Branche principale : `main`.
- Historique de commits : un commit par modification, avec un message qui décrit ce qui change.
