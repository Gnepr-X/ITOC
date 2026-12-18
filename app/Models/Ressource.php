<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ressource extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'poste',
        'departement',
        'site_id',
        'email',
        'telephone',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'matricule', 'matricule');
    }

    public function attributions()
    {
        return $this->hasMany(Attribution::class);
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class);
    }

    public function equipementsActifs()
    {
        return $this->hasManyThrough(
            Equipement::class,
            Attribution::class,
            'ressource_id',
            'id',
            'id',
            'equipement_id'
        )->where('attributions.statut', 'actif');
    }

    public function getNomCompletAttribute()
    {
        return $this->nom . ' ' . $this->prenom;
    }
}