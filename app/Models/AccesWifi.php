<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccesWifi extends Model
{
    protected $table = 'acces_wifis';

    protected $fillable = [
        'site_id',
        'operateur',
        'nom_box',
        'ssid',
        'mot_de_passe',
        'adresse_ip',
        'adresse_mac',
        'date_installation',
        'statut',
        'notes',
    ];

    /**
     * Protection des données sensibles lors de la sérialisation.
     */
    protected $hidden = [
        'mot_de_passe',
    ];

    protected $casts = [
        'date_installation' => 'date',
        'mot_de_passe' => 'encrypted',
    ];

    /**
     * Relation avec le site.
     */
    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * Badge opérateur.
     */
    public function getOperateurBadgeAttribute()
    {
        return match (strtoupper($this->operateur ?? '')) {
            'ORANGE' => 'bg-warning text-dark',
            'MTN'    => 'bg-primary',
            default  => 'bg-secondary',
        };
    }
}