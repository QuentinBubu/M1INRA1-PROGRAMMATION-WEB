<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

/**
 * Charge la liste des catégories depuis le fichier JSON serveur.
 */
class Categories
{
    public static function all(): array
    {
        $path = resource_path('data/categories.json');

        if (! File::exists($path)) {
            return [];
        }

        return File::json($path) ?? [];
    }

    /**
     * @return array<int, string>
     */
    public static function names(): array
    {
        return array_column(self::all(), 'categorie');
    }
}
