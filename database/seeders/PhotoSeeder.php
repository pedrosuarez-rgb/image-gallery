<?php

namespace Database\Seeders;

use App\Models\Photo;
use App\Models\Album;
use Illuminate\Database\Seeder;

class PhotoSeeder extends Seeder
{
    public function run(): void
    {
        $album = Album::first();
        
        if($album) {
            Photo::create([
                'title' => 'Foto de playa',
                'path' => '/storage/sample/beach.jpg',
                'album_id' => $album->id
            ]);
            
            Photo::create([
                'title' => 'Foto de montaña',
                'path' => '/storage/sample/mountain.jpg',
                'album_id' => $album->id
            ]);
        }
    }
}