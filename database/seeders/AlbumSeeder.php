<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\User;
use Illuminate\Database\Seeder;

class AlbumSeeder extends Seeder
{
    public function run(): void
    {
        // Get first user or create one
        $user = User::first();
        
        if($user) {
            // Create sample albums (Spanish names for UI)
            Album::create([
                'name' => 'Vacaciones 2024',
                'description' => 'Fotos de mis vacaciones en la playa',
                'user_id' => $user->id
            ]);
            
            Album::create([
                'name' => 'Familia',
                'description' => 'Momentos especiales con la familia',
                'user_id' => $user->id
            ]);
            
            Album::create([
                'name' => 'Amigos',
                'description' => 'Salidas con amigos',
                'user_id' => $user->id
            ]);
        }
    }
}