-- =============================================================
-- Vite & Gourmand : données de démonstration
-- À importer APRÈS create_tables.sql
-- (comptes de test : admin@test.fr, employe@test.fr, user@test.fr)
-- =============================================================

SET NAMES utf8mb4;
-- Les tables se référencent entre elles : on suspend la vérification pendant l'import
SET FOREIGN_KEY_CHECKS = 0;

INSERT INTO allergene VALUES ('1', 'Gluten');
INSERT INTO allergene VALUES ('2', 'Lactose');
INSERT INTO allergene VALUES ('3', 'Fruits à coque');
INSERT INTO allergene VALUES ('4', 'Œufs');
INSERT INTO allergene VALUES ('5', 'Soja');

INSERT INTO avis VALUES ('1', '5', 'top top', '1', '2026-02-13 14:26:40', '4');
INSERT INTO avis VALUES ('2', '3', 'ça va', '1', '2026-02-17 18:22:57', '4');

INSERT INTO commande VALUES ('1', '2026-02-12 19:01:25', '2026-02-12', '18:55:00', '123 rue du test', '7', '175.00', '10.00', '11', '1', 'livree');
INSERT INTO commande VALUES ('2', '2026-02-12 19:01:41', '2026-02-12', '18:55:00', '123 rue du test', '7', '175.00', '10.00', '11', '1', 'annulee');
INSERT INTO commande VALUES ('3', '2026-02-12 19:10:02', '2026-02-24', '12:09:00', '123 rue du test encore', '4', '88.00', '10.00', '11', '2', 'livree');
INSERT INTO commande VALUES ('4', '2026-02-13 14:25:17', '2026-02-21', '14:25:00', '123 rue du test encore', '10', '220.00', '10.00', '11', '2', 'livree');

INSERT INTO horaire VALUES ('1', 'Lundi', '08:00:00', '18:00:00');
INSERT INTO horaire VALUES ('2', 'Mardi', '08:00:00', '18:00:00');
INSERT INTO horaire VALUES ('3', 'Mercredi', '08:00:00', '18:00:00');
INSERT INTO horaire VALUES ('4', 'Jeudi', '08:00:00', '18:00:00');
INSERT INTO horaire VALUES ('5', 'Vendredi', '08:00:00', '18:00:00');
INSERT INTO horaire VALUES ('6', 'Samedi', '09:00:00', '16:00:00');
INSERT INTO horaire VALUES ('7', 'Dimanche', '09:00:00', '14:00:00');

INSERT INTO menu VALUES ('1', 'Menu Classique', 'Menu traditionnel pour tous types d’événements', 'Classique', 'Classique', '10', '25.00', 'Commande minimum 3 jours à l’avance', '10', '1');
INSERT INTO menu VALUES ('2', 'Menu Végétarien', 'Menu sans viande', 'Événement', 'Végétarien', '8', '22.00', 'Commande minimum 2 jours à l’avance', '8', '1');

INSERT INTO menu_plat VALUES ('1', '1');
INSERT INTO menu_plat VALUES ('2', '1');
INSERT INTO menu_plat VALUES ('1', '2');
INSERT INTO menu_plat VALUES ('2', '3');
INSERT INTO menu_plat VALUES ('1', '4');
INSERT INTO menu_plat VALUES ('2', '5');

INSERT INTO plat VALUES ('1', 'Salade de chèvre chaud', 'Entrée', 'Salade verte, chèvre, miel');
INSERT INTO plat VALUES ('2', 'Saumon rôti', 'Plat', 'Saumon frais et légumes de saison');
INSERT INTO plat VALUES ('3', 'Lasagnes végétariennes', 'Plat', 'Lasagnes aux légumes');
INSERT INTO plat VALUES ('4', 'Tarte aux pommes', 'Dessert', 'Tarte maison');
INSERT INTO plat VALUES ('5', 'Mousse au chocolat', 'Dessert', 'Chocolat noir');
INSERT INTO plat VALUES ('6', 'Testtest', 'miam miam', 'un bon plat pour les gourmands');

INSERT INTO plat_allergene VALUES ('6', '1');
INSERT INTO plat_allergene VALUES ('1', '2');
INSERT INTO plat_allergene VALUES ('5', '2');
INSERT INTO plat_allergene VALUES ('6', '2');
INSERT INTO plat_allergene VALUES ('2', '4');

INSERT INTO role VALUES ('1', 'utilisateur');
INSERT INTO role VALUES ('2', 'employe');
INSERT INTO role VALUES ('3', 'administrateur');

INSERT INTO utilisateur VALUES ('4', 'Admin', 'Test', 'admin@test.fr', '$2y$10$JYEtWPbGWfM05uzFuXvaSeWk.2xkeE30AWRmOg2YUqDtEi1FO22ay', NULL, NULL, '1', '3');
INSERT INTO utilisateur VALUES ('11', 'User', 'Test', 'user@test.fr', '$2y$10$JYEtWPbGWfM05uzFuXvaSeWk.2xkeE30AWRmOg2YUqDtEi1FO22ay', NULL, NULL, '0', '2');
INSERT INTO utilisateur VALUES ('12', 'Employe', 'Test', 'employe@test.fr', '$2y$10$JYEtWPbGWfM05uzFuXvaSeWk.2xkeE30AWRmOg2YUqDtEi1FO22ay', NULL, NULL, '0', '2');
INSERT INTO utilisateur VALUES ('14', 'Test', 'Utilisateur', 'user@test.fr', '$2y$10$84W0rka.l9tuavTSBAilLuPoI8xuBDxnHtuLgHqOcV17sAo4Yxn7e', NULL, NULL, '0', '1');
INSERT INTO utilisateur VALUES ('15', 'Employé', 'Test', 'employe@test.fr', '$2y$10$yU.JUcegCcA5jf7JXv.3Suf3.nOacWOYWgmGscLB5ZT4LSzPrE.mq', NULL, NULL, '1', '2');
INSERT INTO utilisateur VALUES ('16', 'Utilisateur', 'Test', 'user@test.fr', '$2y$10$ZM0s/WP3qSzmte2J./porOBiRXhXKc/5Kfy6WCdurHr1Jt8hQ/AEC', NULL, NULL, '1', '1');

SET FOREIGN_KEY_CHECKS = 1;
