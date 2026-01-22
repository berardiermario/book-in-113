<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vider la table d'abord (pour éviter les doublons)
        Service::truncate();

        // Mariage Premium
        Service::create([
            'name' => 'Mariage Premium',
            'description' => 'Organisation complète de mariage avec décoration luxueuse, traiteur gastronomique, photographe professionnel, et coordination du jour J.',
            'price' => 5000.00,
            'duration' => 480, // 8 heures
            'capacity' => 200,
            'category' => 'mariage',
            'image_url' => '/images/services/mariage-premium.jpg',
        ]);

        // Mariage Standard
        Service::create([
            'name' => 'Mariage Standard',
            'description' => 'Package mariage incluant décoration élégante, traiteur de qualité, et coordination du jour J.',
            'price' => 3000.00,
            'duration' => 360, // 6 heures
            'capacity' => 150,
            'category' => 'mariage',
            'image_url' => '/images/services/mariage-standard.jpg',
        ]);

        // Anniversaire Enfant
        Service::create([
            'name' => 'Anniversaire Enfant',
            'description' => 'Fête d\'anniversaire pour enfants avec animations, décoration thématique, gâteau et goûter.',
            'price' => 500.00,
            'duration' => 180, // 3 heures
            'capacity' => 30,
            'category' => 'anniversaire',
            'image_url' => '/images/services/anniversaire-enfant.jpg',
        ]);

        // Anniversaire Adulte
        Service::create([
            'name' => 'Anniversaire Adulte',
            'description' => 'Célébration d\'anniversaire pour adultes avec cocktail, buffet, DJ et décoration personnalisée.',
            'price' => 1500.00,
            'duration' => 300, // 5 heures
            'capacity' => 80,
            'category' => 'anniversaire',
            'image_url' => '/images/services/anniversaire-adulte.jpg',
        ]);

        // Séminaire Entreprise
        Service::create([
            'name' => 'Séminaire Entreprise',
            'description' => 'Organisation de séminaire d\'entreprise avec salle équipée, pause-café, déjeuner et matériel audiovisuel.',
            'price' => 2500.00,
            'duration' => 480, // 8 heures
            'capacity' => 100,
            'category' => 'corporate',
            'image_url' => '/images/services/seminaire.jpg',
        ]);

        // Team Building
        Service::create([
            'name' => 'Team Building',
            'description' => 'Journée de team building avec activités ludiques, coaching et repas d\'équipe.',
            'price' => 1800.00,
            'duration' => 360, // 6 heures
            'capacity' => 50,
            'category' => 'corporate',
            'image_url' => '/images/services/team-building.jpg',
        ]);

        // Conférence
        Service::create([
            'name' => 'Conférence',
            'description' => 'Organisation de conférence avec grand auditorium, système son/vidéo professionnel, et services techniques.',
            'price' => 4000.00,
            'duration' => 240, // 4 heures
            'capacity' => 300,
            'category' => 'corporate',
            'image_url' => '/images/services/conference.jpg',
        ]);

        // Baptême
        Service::create([
            'name' => 'Baptême',
            'description' => 'Célébration de baptême avec décoration douce, buffet, et animation pour enfants.',
            'price' => 800.00,
            'duration' => 240, // 4 heures
            'capacity' => 60,
            'category' => 'ceremonie',
            'image_url' => '/images/services/bapteme.jpg',
        ]);

        // Soirée Privée
        Service::create([
            'name' => 'Soirée Privée',
            'description' => 'Organisation de soirée privée avec DJ, bar, buffet et décoration sur mesure.',
            'price' => 2000.00,
            'duration' => 300, // 5 heures
            'capacity' => 100,
            'category' => 'reception',
            'image_url' => '/images/services/soiree-privee.jpg',
        ]);

        // Cocktail Dinatoire
        Service::create([
            'name' => 'Cocktail Dinatoire',
            'description' => 'Cocktail dinatoire raffiné avec service traiteur haut de gamme et bar à cocktails.',
            'price' => 1200.00,
            'duration' => 240, // 4 heures
            'capacity' => 80,
            'category' => 'reception',
            'image_url' => '/images/services/cocktail.jpg',
        ]);
    }
}
