<?php
// app/Models/Adresse.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Adresse extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'citoyen_id', 'rue', 'bloc', 'etage', 'arrondissement', 
        'numero', 'immeuble', 'district_urbain'
    ];
    protected $dates = ['deleted_at'];

    public function citoyen()
    {
        return $this->belongsTo(Citoyen::class);
    }
}