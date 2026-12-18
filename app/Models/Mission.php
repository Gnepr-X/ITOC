<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mission extends Model
{
    protected $fillable = [
        'reference',
        'objet',
        'description',
        'site_id',
        'demandeur_id',
        'date_depart',
        'date_retour_prevue',
        'date_retour_effective',
        'moyen_transport',
        'statut',
        'rapport',
        'valide_par',
        'date_validation',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_depart' => 'date',
            'date_retour_prevue' => 'date',
            'date_retour_effective' => 'date',
            'date_validation' => 'datetime',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'demandeur_id');
    }

    public function techniciens(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'employee_mission')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function depenses(): HasMany
    {
        return $this->hasMany(MissionDepense::class);
    }

    public function historiques(): HasMany
    {
        return $this->hasMany(MissionHistorique::class);
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}