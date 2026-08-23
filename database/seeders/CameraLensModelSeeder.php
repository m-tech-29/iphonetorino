<?php

namespace Database\Seeders;

use App\Models\CameraLensModel;
use Illuminate\Database\Seeder;

class CameraLensModelSeeder extends Seeder
{
    /**
     * Seed dei 34 modelli iPhone per la sezione programmatica
     * "vetrino fotocamera" (fonte: create-vetrino-fotocamera.js, array `modelli`).
     * Prezzo unico 60€ per tutti i modelli, tutto incluso.
     */
    public function run(): void
    {
        // [name, slug, repair_notes]
        $modelli = [
            ['iPhone 8', 'iphone-8', 'Vetrino singolo, intervento rapido'],
            ['iPhone 8 Plus', 'iphone-8-plus', 'Doppio vetrino'],
            ['iPhone X', 'iphone-x', 'Doppio vetrino verticale'],
            ['iPhone XR', 'iphone-xr', 'Vetrino singolo'],
            ['iPhone XS', 'iphone-xs', 'Doppio vetrino'],
            ['iPhone XS Max', 'iphone-xs-max', 'Doppio vetrino'],
            ['iPhone 11', 'iphone-11', 'Modulo squadrato doppio'],
            ['iPhone 11 Pro', 'iphone-11-pro', 'Triplo vetrino'],
            ['iPhone 11 Pro Max', 'iphone-11-pro-max', 'Triplo vetrino'],
            ['iPhone 12 mini', 'iphone-12-mini', 'Doppio vetrino diagonale'],
            ['iPhone 12', 'iphone-12', 'Doppio vetrino diagonale'],
            ['iPhone 12 Pro', 'iphone-12-pro', 'Triplo vetrino + LiDAR'],
            ['iPhone 12 Pro Max', 'iphone-12-pro-max', 'Triplo vetrino + LiDAR'],
            ['iPhone 13 mini', 'iphone-13-mini', 'Doppio vetrino diagonale'],
            ['iPhone 13', 'iphone-13', 'Modello più diffuso a Torino'],
            ['iPhone 13 Pro', 'iphone-13-pro', 'Triplo vetrino grandi dimensioni'],
            ['iPhone 13 Pro Max', 'iphone-13-pro-max', 'Triplo vetrino grandi dimensioni'],
            ['iPhone 14', 'iphone-14', 'Doppio vetrino'],
            ['iPhone 14 Plus', 'iphone-14-plus', 'Doppio vetrino'],
            ['iPhone 14 Pro', 'iphone-14-pro', 'Triplo vetrino 48 MP'],
            ['iPhone 14 Pro Max', 'iphone-14-pro-max', 'Triplo vetrino 48 MP'],
            ['iPhone 15', 'iphone-15', 'Doppio vetrino'],
            ['iPhone 15 Plus', 'iphone-15-plus', 'Doppio vetrino'],
            ['iPhone 15 Pro', 'iphone-15-pro', 'Titanio, triplo vetrino'],
            ['iPhone 15 Pro Max', 'iphone-15-pro-max', 'Titanio, triplo vetrino'],
            ['iPhone 16e', 'iphone-16e', 'Vetrino singolo'],
            ['iPhone 16', 'iphone-16', 'Doppio vetrino verticale'],
            ['iPhone 16 Plus', 'iphone-16-plus', 'Doppio vetrino verticale'],
            ['iPhone 16 Pro', 'iphone-16-pro', 'Triplo vetrino'],
            ['iPhone 16 Pro Max', 'iphone-16-pro-max', 'Triplo vetrino'],
            ['iPhone 17', 'iphone-17', 'Novità 2025'],
            ['iPhone Air', 'iphone-air', 'Design sottile, vetrino singolo'],
            ['iPhone 17 Pro', 'iphone-17-pro', 'Nuovo modulo fotocamera'],
            ['iPhone 17 Pro Max', 'iphone-17-pro-max', 'Nuovo modulo fotocamera'],
        ];

        foreach ($modelli as [$name, $slug, $notes]) {
            CameraLensModel::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'price' => 60.00,
                    'repair_notes' => $notes,
                    'meta_title' => "Vetrino Fotocamera {$name} Rotto? Torino in 30 Min | 60€",
                    'meta_description' => "Vetro fotocamera {$name} rotto o crepato? Sostituzione vetrino in 30 minuti a Torino, Corso Allamano 17. Prezzo unico: 60€ tutto incluso. Prenota su WhatsApp.",
                ]
            );
        }
    }
}
