<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'code',
        'description',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

public function ressources()
{
    return $this->hasMany(Ressource::class, 'departement', 'nom');
}
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}