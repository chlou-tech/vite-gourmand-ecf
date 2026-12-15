<?php

/**
 * Rôles des utilisateurs (valeurs de la colonne utilisateur.id_role).
 *
 * On écrit Role::ADMIN plutôt que 3 : le code se lit comme une phrase,
 * et si un numéro change un jour, il suffit de le modifier ici.
 */
final class Role
{
    const CLIENT  = 1; // utilisateur connecté (client)
    const EMPLOYE = 2;
    const ADMIN   = 3;

    private const LIBELLES = [
        self::CLIENT  => 'Utilisateur',
        self::EMPLOYE => 'Employé',
        self::ADMIN   => 'Administrateur',
    ];

    // Classe CSS du badge affiché dans la liste des utilisateurs
    private const BADGES = [
        self::CLIENT  => 'badge-user',
        self::EMPLOYE => 'badge-employee',
        self::ADMIN   => 'badge-admin',
    ];

    // Tous les rôles : [identifiant => libellé]
    public static function all(): array
    {
        return self::LIBELLES;
    }

    public static function label(int $role): string
    {
        return self::LIBELLES[$role] ?? 'Inconnu';
    }

    public static function badgeClass(int $role): string
    {
        return self::BADGES[$role] ?? '';
    }
}
