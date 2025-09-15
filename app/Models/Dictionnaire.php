<?php
// app/Models/Dictionnaire.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dictionnaire extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['code', 'signification', 'type'];
    protected $dates = ['deleted_at'];
}