<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_id',
        'actif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif' => 'boolean',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function passwordHistories(): HasMany
    {
        return $this->hasMany(PasswordHistory::class);
    }

    // Missions créées par cet utilisateur
    public function missionsCreees(): HasMany
    {
        return $this->hasMany(Mission::class, 'created_by');
    }

    // Missions validées par cet utilisateur
    public function missionsValidees(): HasMany
    {
        return $this->hasMany(Mission::class, 'valide_par');
    }

    // Dépenses enregistrées par cet utilisateur
    public function depensesMissions(): HasMany
    {
        return $this->hasMany(MissionDepense::class, 'created_by');
    }

    // Changements de statut effectués par cet utilisateur
    public function historiquesMissions(): HasMany
    {
        return $this->hasMany(MissionHistorique::class, 'user_id');
    }
}