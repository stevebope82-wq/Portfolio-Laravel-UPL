<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// La ligne "use" doit être ici, à l'extérieur de la classe
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'title' => 'SmartTraffic',
            'technologies' => 'Projet phare • Génie Logiciel',
            'description' => 'Système innovant de gestion des circulations routières.',
            'icon' => 'fa-car',
            'is_special' => true
        ]);

        Project::create([
            'title' => 'Applications Web Interactives',
            'technologies' => 'HTML/CSS • PHP • Laravel',
            'description' => 'Création de plateformes sur mesure optimisées.',
            'icon' => 'fa-globe',
            'is_special' => false
        ]);
    }
}