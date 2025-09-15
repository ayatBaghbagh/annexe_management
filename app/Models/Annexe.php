<?php
// app/Models/Annexe.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Annexe extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['code', 'nom'];
    protected $dates = ['deleted_at'];

    public function citoyens()
    {
        return $this->hasMany(Citoyen::class);
    }
}