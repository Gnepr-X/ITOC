<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'poste',
        'department_id',
        'site_id',
        'email',
        'telephone',
        'date_embauche',
        'statut',
        'notes',
    ];

    protected $casts = [
        'date_embauche' => 'date',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    // Missions demandées par cet employé
    public function missionsDemandees(): HasMany
    {
        return $this->hasMany(Mission::class, 'demandeur_id');
    }

    // Missions auxquelles cet employé participe
    public function missions(): BelongsToMany
    {
        return $this->belongsToMany(Mission::class, 'employee_mission')
            ->withPivot('role')
            ->withTimestamps();
    }

    // Dépenses effectuées par cet employé
    public function missionsDepenses(): HasMany
    {
        return $this->hasMany(MissionDepense::class, 'employee_id');
    }

    public function getNomCompletAttribute()
    {
        return trim($this->nom . ' ' . $this->prenom);
    }
}