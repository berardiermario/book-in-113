<?php

namespace Database\Seeders;

    use App\Models\Service;
    use Illuminate\Database\Seeder;
    use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
    {
        // Vider la table d'abord (pour éviter les doublons)
       Service::query()->delete();

        // Mariage Premium
        Service::create([
            'name' => 'Mariage Premium',
            'description' => 'La prestation complète pour votre grand jour. Sonorisation haut de gamme, éclairage LED professionnel, écran vidéo pour vos photos et vidéos, animation durant toute la soirée avec playlist personnalisée selon vos goûts musicaux.',
            'price' => 1500.00,
            'duration_hours' => 8,
            'features' => [
                'Sonorisation professionnelle haut de gamme',
                'Éclairage LED multi-couleurs',
                'Écran vidéo HD pour photos et vidéos',
                'Playlist 100% personnalisée',
                'Animation durant toute la soirée',
                'Micro sans fil pour discours',
                'Mashup et remix exclusifs',
                'Installation et démontage inclus'
            ],
            'is_active' => true
        ]);

        // Soirée Entreprise
        Service::create([
            'name' => 'Soirée Entreprise',
            'description' => 'Animation professionnelle pour vos événements corporate. Ambiance adaptée à votre image, sonorisation de qualité, possibilité de branding visuel sur les écrans.',
            'price' => 800.00,
            'duration_hours' => 4,
            'features' => [
                'Sound system professionnel',
                'Ambiance musicale adaptée',
                'Playlist corporate sur mesure',
                'Possibilité de branding visuel',
                'Micro pour présentations',
                'Setup discret et élégant'
            ],
            'is_active' => true
        ]);

        // Anniversaire Festif
        Service::create([
            'name' => 'Anniversaire Festif',
            'description' => 'Ambiance de fête garantie pour vos anniversaires ! Tous styles musicaux, éclairage festif, animation dynamique pour faire danser vos invités.',
            'price' => 500.00,
            'duration_hours' => 4,
            'features' => [
                'Sono portable haute qualité',
                'Éclairage LED basique',
                'Mix tous styles musicaux',
                'Jeux et animations possibles',
                'Demandes musicales en direct'
            ],
            'is_active' => true
        ]);

        // Soirée Club Privée
        Service::create([
            'name' => 'Soirée Club Privée',
            'description' => 'Ambiance club pour vos soirées privées. Mix live de qualité professionnelle, transitions fluides, possibilité de sets thématiques (Hip-Hop, Electro, Afrobeat, etc.).',
            'price' => 600.00,
            'duration_hours' => 5,
            'features' => [
                'Contrôleur DJ professionnel',
                'Mix live de qualité club',
                'Transitions et mashups',
                'Éclairage ambiance club',
                'Sets thématiques possibles',
                'Vinyles disponibles sur demande'
            ],
            'is_active' => true
        ]);

        // After-Work
        Service::create([
            'name' => 'After-Work & Cocktail',
            'description' => 'Animation musicale pour vos after-works et cocktails. Ambiance lounge en début de soirée, montée en puissance progressive selon l\'ambiance.',
            'price' => 400.00,
            'duration_hours' => 3,
            'features' => [
                'Playlist lounge et cocktail',
                'Ambiance progressive',
                'Sound system adapté',
                'Volume ajustable',
                'Playlist sur mesure'
            ],
            'is_active' => true
        ]);

        // Baptême / Communion
        Service::create([
            'name' => 'Baptême / Communion',
            'description' => 'Animation adaptée pour les événements familiaux et religieux. Musique familiale, possibilité de jeux pour enfants, ambiance conviviale.',
            'price' => 350.00,
            'duration_hours' => 3,
            'features' => [
                'Playlist familiale adaptée',
                'Jeux pour enfants',
                'Micro pour discours',
                'Volume maîtrisé',
                'Ambiance conviviale'
            ],
            'is_active' => true
        ]);
    }


    }
}
