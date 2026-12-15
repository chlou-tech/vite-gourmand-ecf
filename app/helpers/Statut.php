<?php

/**
 * Statuts possibles d'une commande (valeurs de la colonne commande.statut).
 */
final class Statut
{
    const EN_ATTENTE    = 'en_attente';
    const VALIDEE       = 'validee';
    const EN_PREPARATION = 'en_preparation';
    const LIVREE        = 'livree';
    const ANNULEE       = 'annulee';

    private const LIBELLES = [
        self::EN_ATTENTE     => 'En attente',
        self::VALIDEE        => 'Validée',
        self::EN_PREPARATION => 'En préparation',
        self::LIVREE         => 'Livrée',
        self::ANNULEE        => 'Annulée',
    ];

    // Liste des statuts valides (pour vérifier une valeur reçue)
    public static function all(): array
    {
        return array_keys(self::LIBELLES);
    }

    // Texte à afficher (avec accents) pour un statut
    public static function label(string $statut): string
    {
        return self::LIBELLES[$statut] ?? ucfirst(str_replace('_', ' ', $statut));
    }
}
