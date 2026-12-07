<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Utilisateur de l'application.
 *
 * Volontairement non exposé via API Platform : les utilisateurs sont
 * administrés uniquement depuis le backoffice sécurisé (auth + admin).
 */
class User extends Authenticatable
{

    protected $table = 'user';

    protected $primaryKey = 'user_id';

    const CREATED_AT = 'user_date_new';
    const UPDATED_AT = 'user_date_login';

    protected $fillable = [
        'user_login',
        'user_password',
        'user_compte_id',
        'user_mail',
        'role',
    ];

    protected $hidden = [
        'user_password',
    ];

    public function getAuthPasswordName(): string
    {
        return 'user_password';
    }

    public function getAuthPassword(): string
    {
        return (string) $this->user_password;
    }
}
