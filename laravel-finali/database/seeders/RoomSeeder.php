<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run()
    {
        $rooms = [
            [
                'title' => 'Suite Royale',
                'description' => 'Une suite luxueuse avec vue panoramique et jacuzzi privé.',
                'price' => '1999 DHS / nuit',
                'image' => '/images/room1.jpg',
                'type' => 'suite',
                'capacity' => 4,
                'features' => ['Vue panoramique', 'Jacuzzi privé', 'Salon séparé'],
            ],
            [
                'title' => 'Chambre Standard',
                'description' => 'Chambre confortable avec lit double et salle de bain privée.',
                'price' => '699 DHS / nuit',
                'image' => '/images/room2.jpg',
                'type' => 'standard',
                'capacity' => 2,
                'features' => ['Lit double', 'Salle de bain privée', 'Wi-Fi gratuit'],
            ],
            [
                'title' => 'Suite Présidentielle',
                'description' => 'Notre suite la plus luxueuse avec terrasse privée et service de majordome.',
                'price' => '2500 DHS / nuit',
                'image' => '/images/room3.jpg',
                'type' => 'suite',
                'capacity' => 4,
                'features' => ['Terrasse privée', 'Service de majordome', 'Salle à manger'],
            ],
            [
                'title' => 'Suite Deluxe',
                'description' => 'Suite élégante avec vue sur jardin et baignoire à remous.',
                'price' => '1599 DHS / nuit',
                'image' => '/images/room4.jpg',
                'type' => 'suite',
                'capacity' => 3,
                'features' => ['Vue sur jardin', 'Baignoire à remous', 'Coin salon'],
            ],
            [
                'title' => 'Chambre Supérieure',
                'description' => 'Chambre spacieuse avec grand lit et vue sur la ville.',
                'price' => '899 DHS / nuit',
                'image' => '/images/room5.jpg',
                'type' => 'superior',
                'capacity' => 2,
                'features' => ['Grand lit', 'Vue sur la ville', 'Minibar'],
            ],
            [
                'title' => 'Suite Familiale',
                'description' => 'Suite parfaite pour les familles avec deux chambres et salle de jeux.',
                'price' => '1799 DHS / nuit',
                'image' => '/images/room6.jpg',
                'type' => 'family',
                'capacity' => 5,
                'features' => ['Deux chambres', 'Salle de jeux', 'Cuisine équipée'],
            ],
            [
                'title' => 'Chambre Économique',
                'description' => 'Option économique avec lit simple et salle de bain partagée.',
                'price' => '599 DHS / nuit',
                'image' => '/images/room7.jpg',
                'type' => 'economy',
                'capacity' => 2,
                'features' => ['Lit simple', 'Salle de bain partagée', 'Wi-Fi gratuit'],
            ],
            [
                'title' => 'Suite Honeymoon',
                'description' => 'Suite romantique idéale pour les couples avec bain à remous et champagne offert.',
                'price' => '1899 DHS / nuit',
                'image' => '/images/room9.jpg',
                'type' => 'suite',
                'capacity' => 2,
                'features' => ['Lit king-size', 'Bain à remous', 'Champagne offert'],
            ],
            [
                'title' => 'Chambre Vue Montagne',
                'description' => 'Chambre avec vue spectaculaire sur les montagnes et balcon privé.',
                'price' => '849 DHS / nuit',
                'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?q=80&w=2074&auto=format&fit=crop',
                'type' => 'standard',
                'capacity' => 2,
                'features' => ['Vue sur les montagnes', 'Balcon privé', 'Petit-déjeuner inclus'],
            ],
            [
                'title' => 'Suite Executive',
                'description' => 'Suite professionnelle avec bureau spacieux et salon séparé.',
                'price' => '1799 DHS / nuit',
                'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=2074&auto=format&fit=crop',
                'type' => 'suite',
                'capacity' => 2,
                'features' => ['Bureau spacieux', 'Salon séparé', 'Service d\'étage 24h/24'],
            ],
            [
                'title' => 'Chambre Double Deluxe',
                'description' => 'Chambre supérieure avec deux lits doubles et vue sur piscine.',
                'price' => '999 DHS / nuit',
                'image' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?q=80&w=2070&auto=format&fit=crop',
                'type' => 'superior',
                'capacity' => 2,
                'features' => ['Deux lits doubles', 'Coin salon', 'Vue sur piscine'],
            ],
            [
                'title' => 'Villa Privée',
                'description' => 'Villa luxueuse avec piscine privée et trois chambres.',
                'price' => '3500 DHS / nuit',
                'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=2070&auto=format&fit=crop',
                'type' => 'villa',
                'capacity' => 6,
                'features' => ['Piscine privée', 'Trois chambres', 'Cuisine complète'],
            ],
            [
                'title' => 'Chambre Traditionnelle',
                'description' => 'Chambre avec décoration marocaine traditionnelle et terrasse.',
                'price' => '799 DHS / nuit',
                'image' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?q=80&w=2089&auto=format&fit=crop',
                'type' => 'standard',
                'capacity' => 2,
                'features' => ['Décoration marocaine', 'Terrasse', 'Petit-déjeuner traditionnel'],
            ],
            [
                'title' => 'Suite Panoramique',
                'description' => 'Suite avec vue panoramique à 180° et bain à remous extérieur.',
                'price' => '2100 DHS / nuit',
                'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=2070&auto=format&fit=crop',
                'type' => 'suite',
                'capacity' => 2,
                'features' => ['Vue à 180°', 'Terrasse privée', 'Bain à remous extérieur'],
            ],
            [
                'title' => 'Chambre Économique Plus',
                'description' => 'Option économique améliorée avec lit queen-size et salle de bain privée.',
                'price' => '649 DHS / nuit',
                'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=2070&auto=format&fit=crop',
                'type' => 'economy',
                'capacity' => 2,
                'features' => ['Lit queen-size', 'Salle de bain privée', 'Petit bureau'],
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}