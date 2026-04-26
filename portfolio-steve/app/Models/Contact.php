<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    // Autorise le remplissage de ces colonnes dans MySQL
    protected $fillable = [
        'name',
        'email',
        'message',
    ];
}