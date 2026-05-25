<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'utilisateurs';               // Table personnalisée

    protected $fillable = [
        'nom',                       // au lieu de 'name'
        'email',
        'mot_de_passe',              // au lieu de 'password'
        'telephone',
        'role',
        'date_inception',
    ];

    protected $hidden = [
        'mot_de_passe',              // cache le bon champ
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'mot_de_passe' => 'hashed',   // Laravel hash automatiquement
    ];

    // Indiquer à Laravel quel champ utiliser pour l'authentification
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    // Relation avec Voyageur (si nécessaire)
    public function voyageur()
    {
        return $this->hasOne(Voyageur::class, 'user_id'); // ou 'utilisateur_id'
    }
}