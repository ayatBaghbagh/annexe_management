<?php
// app/Models/Citoyen.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Citoyen extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nom', 'prenom', 'cni', 'adresse_abregee', 'adresse_complete', 'annexe_id'];
    protected $dates = ['deleted_at'];

    public function annexe()
    {
        return $this->belongsTo(Annexe::class);
    }

    public function adresse()
    {
        return $this->hasOne(Adresse::class);
    }
}