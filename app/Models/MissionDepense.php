<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionDepense extends Model
{
    protected $table = 'mission_depenses';

    protected $fillable = [
        'reference',
        'mission_id',
        'employee_id',
        'categorie',
        'designation',
        'montant',
        'date_depense',
        'fournisseur',
        'numero_justificatif',
        'justificatif',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_depense' => 'date',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function technicien(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}