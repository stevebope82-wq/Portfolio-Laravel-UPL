<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Autorise la gestion de ces données via le futur Dashboard
    protected $fillable = [
        'title',
        'technologies',
        'description',
        'icon',
        'is_special',
    ];
}